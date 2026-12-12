<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;

/**
 * Busca livre da listagem de emitentes: cada valor é procurado (`LIKE %valor%`) em qualquer
 * uma das colunas; vários valores precisam todos casar. Em `issuers.cnpj_cpf` a pontuação é
 * ignorada.
 */
final class FiscalNfseSdkIssuerCustomSearchDto extends FiscalNfseSdkInputDto
{
    public const COLUMNS = [
        'issuers.cnpj_cpf',
        'issuers.x_nome',
        'issuers.external_id',
        'issuers.im',
        'issuers.c_mun',
    ];

    /** @var array<int, string> */
    #[PzRequired, PzMin(1), PzMax(10), PzIn(self::COLUMNS)]
    public array $columns = [];

    /** @var array<int, string> */
    #[PzRequired, PzMin(1), PzMax(5)]
    public array $values = [];

    /**
     * @param  array<int, string>  $columns
     */
    public static function make(string $value, array $columns = ['issuers.x_nome', 'issuers.cnpj_cpf']): self
    {
        return self::from(['columns' => $columns, 'values' => [$value]]);
    }
}
