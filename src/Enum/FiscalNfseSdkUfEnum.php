<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Unidade federada (sigla). `EX` = exterior.
 *
 * Espelho de `UfEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkUfEnum: string
{
    /** Acre */
    case AC = 'AC';

    /** Alagoas */
    case AL = 'AL';

    /** Amazonas */
    case AM = 'AM';

    /** Amapá */
    case AP = 'AP';

    /** Bahia */
    case BA = 'BA';

    /** Ceará */
    case CE = 'CE';

    /** Distrito Federal */
    case DF = 'DF';

    /** Espírito Santo */
    case ES = 'ES';

    /** Goiás */
    case GO = 'GO';

    /** Maranhão */
    case MA = 'MA';

    /** Minas Gerais */
    case MG = 'MG';

    /** Mato Grosso do Sul */
    case MS = 'MS';

    /** Mato Grosso */
    case MT = 'MT';

    /** Pará */
    case PA = 'PA';

    /** Paraíba */
    case PB = 'PB';

    /** Pernambuco */
    case PE = 'PE';

    /** Piauí */
    case PI = 'PI';

    /** Paraná */
    case PR = 'PR';

    /** Rio de Janeiro */
    case RJ = 'RJ';

    /** Rio Grande do Norte */
    case RN = 'RN';

    /** Rondônia */
    case RO = 'RO';

    /** Roraima */
    case RR = 'RR';

    /** Rio Grande do Sul */
    case RS = 'RS';

    /** Santa Catarina */
    case SC = 'SC';

    /** Sergipe */
    case SE = 'SE';

    /** São Paulo */
    case SP = 'SP';

    /** Tocantins */
    case TO = 'TO';

    /** Exterior */
    case EX = 'EX';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::AC => 'Acre',
            self::AL => 'Alagoas',
            self::AM => 'Amazonas',
            self::AP => 'Amapá',
            self::BA => 'Bahia',
            self::CE => 'Ceará',
            self::DF => 'Distrito Federal',
            self::ES => 'Espírito Santo',
            self::GO => 'Goiás',
            self::MA => 'Maranhão',
            self::MG => 'Minas Gerais',
            self::MS => 'Mato Grosso do Sul',
            self::MT => 'Mato Grosso',
            self::PA => 'Pará',
            self::PB => 'Paraíba',
            self::PE => 'Pernambuco',
            self::PI => 'Piauí',
            self::PR => 'Paraná',
            self::RJ => 'Rio de Janeiro',
            self::RN => 'Rio Grande do Norte',
            self::RO => 'Rondônia',
            self::RR => 'Roraima',
            self::RS => 'Rio Grande do Sul',
            self::SC => 'Santa Catarina',
            self::SE => 'Sergipe',
            self::SP => 'São Paulo',
            self::TO => 'Tocantins',
            self::EX => 'Exterior',
        };
    }
}
