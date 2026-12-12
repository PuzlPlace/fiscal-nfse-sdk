<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerUpsert\Services;

use BackedEnum;
use Closure;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerOpSimpNacEnum;
use Puzl\FiscalNfseSdk\Features\IssuerFind\Gateways\FiscalNfseSdkIssuerFindGateway;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerCustomSearchDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerListFilterDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Gateways\FiscalNfseSdkIssuerListGateway;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos\FiscalNfseSdkIssuerSeriesDto;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos\FiscalNfseSdkIssuerUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Gateways\FiscalNfseSdkIssuerCreateGateway;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Gateways\FiscalNfseSdkIssuerUpdateGateway;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Issuer\FiscalNfseSdkIssuerViewDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use Puzl\PzRequest\Contract\PzRequestInterface;

/**
 * Cria o emitente se o CNPJ/CPF ainda não está cadastrado, ou atualiza o existente — quem
 * chama não precisa saber qual dos dois.
 *
 * 1. Procura pelo `cnpj_cpf` (identidade do emitente, única na API): busca na listagem e
 *    confere a igualdade exata, porque a busca da API é por trecho (`LIKE`).
 * 2. Não achou: POST (201). Pedido com `is_active = false` vira POST + PUT, porque todo
 *    emitente nasce ativo.
 * 3. Achou: PUT (200) do cadastro atual com as mudanças por cima — o PUT da API é completo,
 *    então o SDK mescla para nada se perder:
 *    - campo não informado mantém o atual (informado como `null` no `from()` apaga);
 *    - série casada por `tp_amb` + `serie` herda o `id` (atualiza em vez de criar), a nova é
 *      criada e a não mencionada fica como está;
 *    - `next_number` menor que o atual é descartado: a numeração não volta, e a API recusaria.
 * 4. Corrida: dois upserts do mesmo CNPJ ao mesmo tempo — o POST que perder volta 422 em
 *    `cnpj_cpf`; o serviço procura de novo e atualiza.
 */
final class FiscalNfseSdkIssuerUpsertService
{
    /** Campos do cadastro, na ordem do DTO (sem as séries, mescladas à parte). */
    private const FIELDS = [
        'external_id', 'cnpj_cpf', 'caepf', 'im', 'x_nome', 'x_lgr', 'nro', 'x_cpl', 'x_bairro', 'c_mun', 'cep',
        'fone', 'email', 'op_simp_nac', 'reg_ap_trib_sn', 'reg_esp_trib', 'provider',
    ];

    private const SERIES_FIELDS = ['tp_amb', 'serie', 'description', 'numbering_mode', 'next_number', 'is_active'];

    /** Página da busca por CNPJ: o mesmo trecho pode casar com mais de um documento. */
    private const SEARCH_LIMIT = 100;

    /**
     * @param  Closure(): PzRequestInterface  $requestFactory
     */
    public function __construct(
        private readonly FiscalNfseSdkConfig $config,
        private readonly Closure $requestFactory,
    ) {
    }

    public function execute(FiscalNfseSdkIssuerUpsertDto $input): FiscalNfseSdkIssuerResultDto
    {
        $errors = $input->validationErrors();
        if ($errors !== []) {
            return FiscalNfseSdkIssuerResultDto::validationFailure($errors);
        }

        $existing = $this->findByDocument((string) $input->cnpj_cpf);
        if ($existing instanceof FiscalNfseSdkResultDto && $existing->has_error) {
            return FiscalNfseSdkIssuerResultDto::failureOf($existing);
        }

        if ($existing instanceof FiscalNfseSdkIssuerResultDto && $existing->issuer !== null) {
            return $this->update($existing->issuer, $input);
        }

        $created = (new FiscalNfseSdkIssuerCreateGateway($this->config, $this->requestFactory))->execute($this->createBody($input));

        if ($created->isValidationError() && isset($created->errors['cnpj_cpf'])) {
            // Outro upsert criou o mesmo CNPJ entre a busca e o POST: agora é update.
            $existing = $this->findByDocument((string) $input->cnpj_cpf);

            return $existing instanceof FiscalNfseSdkIssuerResultDto && $existing->issuer !== null
                ? $this->update($existing->issuer, $input)
                : $created;
        }

        if ($created->isSuccess() && $input->is_active === false && $created->issuer !== null) {
            $deactivated = $this->update($created->issuer, $input);

            // Para quem chama, continua sendo uma criação.
            return $deactivated->has_error ? $deactivated : FiscalNfseSdkIssuerResultDto::from([...$deactivated->toArray(), 'http_status' => 201]);
        }

        return $created;
    }

    /**
     * O emitente com séries e certificados, ou `null` se o documento não está cadastrado.
     * Falha da API volta como resultado com erro.
     */
    private function findByDocument(string $document): FiscalNfseSdkIssuerResultDto|FiscalNfseSdkResultDto|null
    {
        $list = new FiscalNfseSdkIssuerListGateway($this->config, $this->requestFactory);
        $filter = FiscalNfseSdkIssuerListFilterDto::from([
            'limit' => self::SEARCH_LIMIT,
            'custom_search' => FiscalNfseSdkIssuerCustomSearchDto::make($document, ['issuers.cnpj_cpf']),
        ]);

        do {
            $page = $list->execute($filter);
            if ($page->has_error) {
                return $page;
            }

            foreach ($page->items as $item) {
                if ($item->cnpj_cpf === $document && $item->public_id !== null) {
                    return (new FiscalNfseSdkIssuerFindGateway($this->config, $this->requestFactory))->execute($item->public_id);
                }
            }

            $filter->page = $page->next_page;
        } while ($page->hasNextPage());

        return null;
    }

    private function update(FiscalNfseSdkIssuerViewDto $current, FiscalNfseSdkIssuerUpsertDto $input): FiscalNfseSdkIssuerResultDto
    {
        return (new FiscalNfseSdkIssuerUpdateGateway($this->config, $this->requestFactory))
            ->execute((string) $current->public_id, $this->updateBody($current, $input));
    }

    /**
     * @return array<string, mixed>
     */
    private function createBody(FiscalNfseSdkIssuerUpsertDto $input): array
    {
        $body = $input->toPayload();
        unset($body['is_active']);
        $body['issuer_series'] ??= [];

        return $body;
    }

    /**
     * O cadastro atual com as mudanças do pedido por cima — o corpo do PUT completo.
     *
     * @return array<string, mixed>
     */
    private function updateBody(FiscalNfseSdkIssuerViewDto $current, FiscalNfseSdkIssuerUpsertDto $input): array
    {
        $body = [];
        foreach (self::FIELDS as $field) {
            $body[$field] = self::changed($input, $field) ? self::scalar($input->{$field}) : $current->{$field};
        }

        // regApTribSN só existe para ME/EPP: quem sai do regime não pode levar o valor antigo.
        if ($body['op_simp_nac'] !== FiscalNfseSdkIssuerOpSimpNacEnum::ME_EPP->value) {
            $body['reg_ap_trib_sn'] = null;
        }

        $body['is_active'] = $input->is_active ?? $current->is_active;
        $body['issuer_series'] = $this->mergeSeries($current, $input);

        return $body;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mergeSeries(FiscalNfseSdkIssuerViewDto $current, FiscalNfseSdkIssuerUpsertDto $input): array
    {
        $merged = [];
        foreach ($current->issuer_series as $series) {
            $merged[$series->tp_amb.'|'.$series->serie] = [
                'id' => $series->id,
                'tp_amb' => $series->tp_amb,
                'serie' => $series->serie,
                'description' => $series->description,
                'numbering_mode' => $series->numbering_mode,
                'next_number' => $series->next_number,
                'is_active' => $series->is_active,
            ];
        }

        foreach ($input->issuer_series as $series) {
            $key = self::scalar($series->tp_amb).'|'.$series->serie;
            $existing = $merged[$key] ?? null;
            $values = $existing ?? [];

            foreach (self::SERIES_FIELDS as $field) {
                if (self::changed($series, $field)) {
                    $values[$field] = self::scalar($series->{$field});
                }
            }

            // Numeração não volta: um número menor que o atual seria recusado pela API (406).
            if ($existing !== null && (int) ($values['next_number'] ?? 0) < (int) $existing['next_number']) {
                $values['next_number'] = $existing['next_number'];
            }

            $merged[$key] = $values;
        }

        return array_values(array_map(
            static fn (array $series): array => array_filter($series, static fn (mixed $value): bool => $value !== null),
            $merged,
        ));
    }

    /**
     * O campo deve sobrescrever o atual? Sim se veio no `from()` (inclusive como `null`, para
     * apagar) ou se foi preenchido por atribuição.
     */
    private static function changed(FiscalNfseSdkIssuerUpsertDto|FiscalNfseSdkIssuerSeriesDto $dto, string $field): bool
    {
        return $dto->{$field} !== null || $dto->wasProvided($field);
    }

    private static function scalar(mixed $value): mixed
    {
        return $value instanceof BackedEnum ? $value->value : $value;
    }
}
