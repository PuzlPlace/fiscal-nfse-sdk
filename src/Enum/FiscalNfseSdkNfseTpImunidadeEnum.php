<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo de imunidade do ISSQN (CF art. 150, VI) (`tpImunidade`).
 *
 * Espelho de `NfseTpImunidadeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpImunidadeEnum: string
{
    /** Imunidade não informada */
    case NOT_INFORMED = '0';

    /** Patrimônio, renda ou serviços uns dos outros (a) */
    case RECIPROCAL = '1';

    /** Templos de qualquer culto (b) */
    case TEMPLES = '2';

    /** Partidos, sindicatos, educação e assistência social sem fins lucrativos (c) */
    case NON_PROFIT_ENTITIES = '3';

    /** Livros, jornais, periódicos e o papel destinado à sua impressão (d) */
    case BOOKS_AND_PAPER = '4';

    /** Fonogramas e videofonogramas musicais produzidos no Brasil (e) */
    case PHONOGRAMS = '5';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_INFORMED => 'Imunidade não informada',
            self::RECIPROCAL => 'Patrimônio, renda ou serviços uns dos outros (a)',
            self::TEMPLES => 'Templos de qualquer culto (b)',
            self::NON_PROFIT_ENTITIES => 'Partidos, sindicatos, educação e assistência social sem fins lucrativos (c)',
            self::BOOKS_AND_PAPER => 'Livros, jornais, periódicos e o papel destinado à sua impressão (d)',
            self::PHONOGRAMS => 'Fonogramas e videofonogramas musicais produzidos no Brasil (e)',
        };
    }
}
