<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Regime de apuração do IBS/CBS do optante do Simples Nacional (NT 009) (`regApIBSCBSSN`).
 *
 * Espelho de `NfseRegApIbsCbsSnEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseRegApIbsCbsSnEnum: string
{
    /** IBS e CBS apurados no Simples Nacional */
    case IBS_CBS_IN_SN = '1';

    /** CBS no Simples Nacional e IBS no regime regular */
    case CBS_IN_SN_IBS_REGULAR = '2';

    /** IBS e CBS no regime regular */
    case IBS_CBS_REGULAR = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::IBS_CBS_IN_SN => 'IBS e CBS apurados no Simples Nacional',
            self::CBS_IN_SN_IBS_REGULAR => 'CBS no Simples Nacional e IBS no regime regular',
            self::IBS_CBS_REGULAR => 'IBS e CBS no regime regular',
        };
    }
}
