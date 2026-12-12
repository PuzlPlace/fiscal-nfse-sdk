<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use InvalidArgumentException;

/**
 * Certificado digital A1 do emitente — entrada de `issuerCertificateUpsert()`: "este é o
 * certificado em uso".
 *
 * O PFX vai em base64, com a senha. Se ele já é o certificado ativo do emitente, nada é
 * enviado. Senão, a API abre o arquivo, confere validade e titular (raiz do CNPJ ou o CPF do
 * emitente), coloca o novo em uso e marca o anterior como `REPLACED`. PFX e senha nunca
 * voltam.
 *
 * `toArray()`/`toJson()` mascaram os dois — costumam terminar em log. O valor real continua
 * nas propriedades e é o que vai para a API.
 */
final class FiscalNfseSdkIssuerCertificateUpsertDto extends FiscalNfseSdkInputDto
{
    #[PzRequired, PzLength(max: 1000000)]
    public ?string $pfx_base64 = null;

    #[PzRequired, PzLength(max: 255)]
    public ?string $password = null;

    /**
     * @param  string  $pfx  bytes do arquivo .pfx/.p12 (não o base64)
     */
    public static function fromContent(string $pfx, #[\SensitiveParameter] string $password): self
    {
        return self::from(['pfx_base64' => base64_encode($pfx), 'password' => $password]);
    }

    /**
     * @throws InvalidArgumentException arquivo inexistente ou ilegível
     */
    public static function fromFile(string $path, #[\SensitiveParameter] string $password): self
    {
        $content = is_file($path) && is_readable($path) ? file_get_contents($path) : false;

        if ($content === false || $content === '') {
            throw new InvalidArgumentException(sprintf('FiscalNfseSdk: não foi possível ler o certificado em "%s".', $path));
        }

        return self::fromContent($content, $password);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'pfx_base64' => $this->pfx_base64 === null ? null : sprintf('(%d caracteres)', strlen($this->pfx_base64)),
            'password' => $this->password === null || $this->password === '' ? $this->password : '********',
        ];
    }
}
