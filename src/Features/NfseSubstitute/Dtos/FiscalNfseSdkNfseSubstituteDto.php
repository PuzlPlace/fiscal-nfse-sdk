<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseSubstitute\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseSubstCMotivoEnum;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Substituição de uma NFS-e — entrada de `nfseSubstitute()`: a NOVA nota (o mesmo DTO da
 * emissão, com uma `reference` própria) e o motivo.
 *
 * A API emite a substituta apontando para a original (grupo `subst`). A original só vira
 * `SUBSTITUTED` quando o Ambiente Nacional registra o evento 105102 nela, depois que a
 * substituta é autorizada (webhook `nfse.substituted`). A substituta precisa ser do mesmo
 * emitente e ambiente da original.
 *
 * Na API o corpo é plano (os campos da nota e os do motivo no mesmo nível): `toPayload()` junta
 * os dois, e os erros de validação da nota saem com o mesmo nome de campo da emissão.
 */
final class FiscalNfseSdkNfseSubstituteDto extends FiscalNfseSdkInputDto
{
    /** A nota substituta, como em `nfseCreate()`. */
    #[PzRequired]
    public ?FiscalNfseSdkNfseCreateDto $nfse = null;

    /** [cMotivo] Motivo da substituição. */
    #[PzRequired]
    public ?FiscalNfseSdkNfseSubstCMotivoEnum $subst_c_motivo = null;

    /** [xMotivo] Descrição do motivo, 15 a 255 caracteres. */
    #[PzRequired, PzLength(min: 15, max: 255)]
    public ?string $subst_x_motivo = null;

    /**
     * @throws \Puzl\PzDto\Exceptions\PzDtoValidationException
     */
    public static function make(FiscalNfseSdkNfseCreateDto $nfse, FiscalNfseSdkNfseSubstCMotivoEnum $cMotivo, string $xMotivo): self
    {
        return self::from(['nfse' => $nfse, 'subst_c_motivo' => $cMotivo, 'subst_x_motivo' => $xMotivo]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        $payload = parent::toPayload();
        $nfse = $payload['nfse'] ?? [];
        unset($payload['nfse']);

        return [...$nfse, ...$payload];
    }

    /**
     * Erros da nota sem o prefixo `nfse.`: o mesmo nome que a API devolve no 422.
     *
     * @return array<string, array<int, string>>
     */
    public function validationErrors(): array
    {
        $errors = [];
        foreach (parent::validationErrors() as $field => $messages) {
            $errors[str_starts_with($field, 'nfse.') ? substr($field, 5) : $field] = $messages;
        }

        return $errors;
    }
}
