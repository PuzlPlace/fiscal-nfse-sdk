<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Processo de emissão da DPS (`procEmi`).
 *
 * Espelho de `NfseProcEmiEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseProcEmiEnum: string
{
    /** API do contribuinte */
    case TAXPAYER_API = '1';

    /** Emissor web */
    case WEB = '2';

    /** Aplicativo móvel */
    case APP = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAXPAYER_API => 'API do contribuinte',
            self::WEB => 'Emissor web',
            self::APP => 'Aplicativo móvel',
        };
    }
}
