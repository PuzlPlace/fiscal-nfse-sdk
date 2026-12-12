<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Support;

use Closure;
use Puzl\PzRequest\Contract\PzRequestInterface;
use Puzl\PzRequest\PzResponse;
use RuntimeException;

/**
 * Fila de respostas + histórico de requisições, compartilhados por todos os `PzRequestSpy`
 * que a fábrica cria (o SDK cria um transporte novo por chamada).
 */
final class PzRequestRecorder
{
    /** @var array<int, PzResponse> */
    private array $responses = [];

    /** @var array<int, RecordedRequest> */
    public array $requests = [];

    /** @return Closure(): PzRequestInterface */
    public function factory(): Closure
    {
        return fn (): PzRequestInterface => new PzRequestSpy($this);
    }

    /**
     * Enfileira uma resposta. Array vira JSON; string vai crua (XML, PDF, HTML de proxy...).
     *
     * @param  array<int|string, mixed>|string  $body
     */
    public function respond(int $status, array|string $body = '', string $statusText = 'OK'): self
    {
        $content = is_array($body) ? (string) json_encode($body) : $body;
        $this->responses[] = new PzResponse($status, $statusText, $content, '');

        return $this;
    }

    /**
     * Sucesso no envelope da API: `{error: false, message, data}`.
     */
    public function respondData(int $status, mixed $data, string $message = 'Sucesso'): self
    {
        return $this->respond($status, ['error' => false, 'message' => $message, 'data' => $data]);
    }

    /**
     * Erro no contrato da API: `{code, message, errors}`.
     *
     * @param  array<string, array<int, string>>  $errors
     */
    public function respondError(int $status, string $code, string $message, array $errors = []): self
    {
        return $this->respond($status, ['code' => $code, 'message' => $message, 'errors' => $errors], 'Error');
    }

    public function record(RecordedRequest $request): PzResponse
    {
        $this->requests[] = $request;

        if ($this->responses === []) {
            throw new RuntimeException('PzRequestRecorder: requisição sem resposta programada: '.$request->method.' '.$request->endpoint);
        }

        return array_shift($this->responses);
    }

    public function last(): RecordedRequest
    {
        if ($this->requests === []) {
            throw new RuntimeException('PzRequestRecorder: nenhuma requisição foi feita.');
        }

        return $this->requests[array_key_last($this->requests)];
    }
}
