<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos;

/**
 * Arquivo devolvido pela API: XML da NFS-e, do evento ou de um passo da linha do tempo, ou o
 * DANFSe em PDF.
 *
 * `content` traz os bytes exatamente como a API os entregou — o XML assinado não pode ser
 * reformatado, ou a assinatura deixa de conferir.
 */
final class FiscalNfseSdkFileResultDto extends FiscalNfseSdkResultDto
{
    /** Bytes do arquivo; vazio quando `has_error`. */
    public string $content = '';

    /** `application/xml` ou `application/pdf`. */
    public string $content_type = '';

    /** Nome sugerido, no padrão da API (`{ch_nfse}.xml`, `{ch_nfse}.pdf`...), quando dá para saber. */
    public string $filename = '';

    /**
     * Grava o arquivo em disco. Devolve `false` se não houver conteúdo ou a escrita falhar.
     */
    public function saveTo(string $path): bool
    {
        if ($this->has_error || $this->content === '') {
            return false;
        }

        return file_put_contents($path, $this->content) === strlen($this->content);
    }

    /**
     * Sem os bytes: `toArray()`/`toJson()` costumam terminar em log, e um PDF inteiro no log
     * só atrapalha. O conteúdo continua na propriedade.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $values = parent::toArray();
        $values['content'] = sprintf('(%d bytes)', strlen($this->content));

        return $values;
    }
}
