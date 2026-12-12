<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Exception;

/**
 * Configuração ausente ou inválida no projeto que instalou o SDK.
 *
 * A mensagem cita a variável de ambiente exata: quem vê este erro normalmente está
 * integrando o pacote pela primeira vez, e "config inválida" sem o nome da chave vira uma
 * caça ao tesouro pelo `config/fiscalnfsesdk.php`.
 */
final class FiscalNfseSdkConfigurationException extends FiscalNfseSdkException
{
    /**
     * @param  string  $configKey  chave em config/fiscalnfsesdk.php (ex.: 'token')
     * @param  string  $envKey  variável de ambiente correspondente (ex.: 'FISCAL_NFSE_API_TOKEN')
     */
    public static function missing(string $configKey, string $envKey): self
    {
        return new self(sprintf(
            'FiscalNfseSdk: a configuração "fiscalnfsesdk.%s" está vazia. Defina %s no .env do projeto.',
            $configKey,
            $envKey,
        ));
    }

    public static function invalid(string $configKey, string $envKey, string $expected): self
    {
        return new self(sprintf(
            'FiscalNfseSdk: a configuração "fiscalnfsesdk.%s" tem um valor inválido. Defina %s com %s.',
            $configKey,
            $envKey,
            $expected,
        ));
    }
}
