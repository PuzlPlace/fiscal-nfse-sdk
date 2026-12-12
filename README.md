# FiscalNfseSdk

SDK Laravel de integração com o **Fiscal-nfse**, o microserviço de emissão de **NFS-e** (Ambiente Nacional e provedores municipais diretos).

Um `composer require`, duas variáveis no `.env`, e o seu sistema emite, consulta, cancela e substitui notas de serviço, com DTOs tipados, validação local e verificação de webhooks.

> 📖 **Documentação completa:** abra [`docs/site/index.html`](docs/site/index.html) no navegador.

```php
use Puzl\FiscalNfseSdk\Laravel\FiscalNfseSdk;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;

$result = FiscalNfseSdk::nfseCreate(FiscalNfseSdkNfseCreateDto::from($dadosDaNota));

if ($result->has_error) {
    // 422: $result->errors['nfse_parties.0.cep'] · 409: $result->error_code === 'FNS-4001'...
}

$result->nfse->public_id; // 201: aceita e em processamento. O desfecho chega por webhook
```

O SDK não lança exceção por falha da API ou da rede. Toda operação retorna um DTO com `has_error`, e o produto decide o que fazer.

---

## Instalação

O pacote e as duas dependências Puzl (`puzl/pzdto`, `puzl/pzrequest`) vêm de repositórios VCS. O Composer não herda `repositories` de dependências, então declare **os três**. No `require`, basta o SDK:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/PuzlPlace/fiscal-nfse-sdk.git" },
    { "type": "vcs", "url": "https://github.com/PuzlPlace/PzDto.git" },
    { "type": "vcs", "url": "https://github.com/PuzlPlace/PzRequest.git" }
],
"require": {
    "puzl/fiscal-nfse-sdk": "^1.0"
}
```

```bash
composer update puzl/fiscal-nfse-sdk
php artisan vendor:publish --tag=fiscalnfsesdk-config   # opcional
```

Os repositórios são públicos, então não precisa de token. Em CI, um `COMPOSER_AUTH` com token só evita o limite de requisições anônimas do GitHub. O provider e a facade `FiscalNfseSdk` são registrados por auto-discovery. Na injeção de dependência, peça a **interface** `FiscalNfseSdkClientInterface`, nunca a classe concreta: é ela que `FiscalNfseSdk::fake()` substitui.

## Configuração

| Variável | Padrão | Uso |
|---|---|---|
| `FISCAL_NFSE_BASE_URL` | — | URL do Fiscal-nfse, sem `/api`. |
| `FISCAL_NFSE_API_TOKEN` | — | O `NFSE_API_TOKEN` do serviço (`Authorization: Bearer`). |
| `FISCAL_NFSE_TIMEOUT` | `30` | Segundos de leitura e total. |
| `FISCAL_NFSE_CONNECT_TIMEOUT` | `10` | Segundos para conectar. |
| `FISCAL_NFSE_WEBHOOK_SECRET` | — | O `NFSE_WEBHOOK_SECRET` do Fiscal-nfse (`whsec_...`). Só para verificar webhooks. |
| `FISCAL_NFSE_WEBHOOK_TOLERANCE` | `300` | Diferença máxima de horário do webhook, em segundos. |

A configuração é validada na primeira chamada, não no boot. Faltando algo, `FiscalNfseSdkConfigurationException` cita a variável exata. `FiscalNfseSdk::isConfigured()` não lança exceção.

## Operações

| Área | Métodos |
|---|---|
| Emitentes | `issuerUpsert()` · `issuerList()` · `issuerFind()` · `issuerDelete()` · `issuerCertificateUpsert()` · `issuerCertificateFind()` |
| NFS-e | `nfseCreate()` · `nfseList()` · `nfseFind()` · `nfseSync()` · `nfseCancel()` · `nfseSubstitute()` · `nfseDiscard()` |
| Documentos | `nfseXml()` · `nfseDanfse()` · `nfsePreview()` · `nfseEventList()` · `nfseEventXml()` · `nfseTimeline()` · `nfseTimelineXml()` |
| Tabelas de referência | `taxReferenceVersions()` · `taxReferenceResolve()` · `taxReferenceList()` · `taxReferenceMunicipalAgreement()` · `taxReferenceMunicipalParameter()` |
| Webhooks | `webhookEventVerify()` · `webhookEventList()` · `webhookEventTest()` · `webhookEventRedeliver()` |

Pontos que exigem atenção:

- **Assíncrono:** emitir e substituir respondem `201` (aceita), sync e cancelar respondem `202`. O desfecho vem por webhook ou por consulta. Aceita não é "autorizada". `$result->isAccepted()` cobre os dois casos.
- **Idempotência:** a `reference` é a chave permanente da emissão. Depois de um timeout, repita a **mesma** chamada: ou cria, ou devolve a nota que já existe.
- **Cancelamento devolve o evento:** `nfseCancel()` traz `$result->event` (o pedido 101101), não a nota. O desfecho chega em `nfse.canceled` ou `nfse.cancellation_rejected`.
- **Substituição é uma nota nova:** `nfseSubstitute()` emite a substituta (com `reference` própria) e devolve a NOVA nota. A original vira `SUBSTITUTED` quando o Ambiente Nacional registra o evento.
- **Ator:** `FiscalNfseSdk::withActor($id, $name)->nfseCancel(...)` devolve uma **cópia** do client que envia `X-Actor-Id`/`X-Actor-Name` (base64url) em toda chamada, para a linha do tempo (`nfseTimeline()`) registrar quem pediu. A instância original não muda (seguro no Octane).
- **Upsert:** `issuerUpsert()` procura o emitente pelo CNPJ/CPF e cria ou atualiza (mesclando com o cadastro atual). `issuerCertificateUpsert()` não reenvia um PFX que já é o ativo.
- **Rejeição do provedor não é erro HTTP:** a nota fica `REJECTED`, com o motivo em `$nfse->provider_result` e `$nfse->last_error`. Corrija e reenvie com a mesma `reference`.
- **Decimais:** aceitam `int`, `float` ou `string`. O SDK envia string na escala da API. Casas a mais são recusadas, nunca arredondadas.
- **Enums na saída:** campos chegam como string (valor cru) e cada um tem um `*Enum()`. Um valor novo da API não quebra o parsing.

## Tratamento de erro

Todo retorno estende `FiscalNfseSdkResultDto`: `has_error`, `error_code`, `error_message`, `errors` (por campo, em notação de ponto), `http_status` e os helpers `isSuccess()`, `isAccepted()`, `getErrorCode()`, `isValidationError()`, `isNotFound()`, `isRateLimited()`, `isServiceUnavailable()`, `isRetryable()` e `firstFieldError()`.

```php
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum as Code;

match ($result->getErrorCode()) {
    Code::VALIDATION_ERROR => mostrar($result->errors),
    Code::REFERENCE_IN_PROGRESS => tentarDeNovo(),
    default => $result->isRetryable() ? tentarDeNovo() : falhar($result),
};
```

`CONNECTION_FAILED` (rede) e `UNEXPECTED_RESPONSE` (resposta fora do contrato) são códigos do próprio SDK.

## Webhooks

```php
$event = FiscalNfseSdk::webhookEventVerify(
    FiscalNfseSdkWebhookEventVerifyDto::fromHeaders($request->getContent(), $request->headers->all()),
);

if ($event->has_error) {
    return response('', 401);
}

// $event->id se repete nas reentregas: use como chave de idempotência.
match ($event->typeEnum()) {
    FiscalNfseSdkWebhookEventTypeEnum::NFSE_AUTHORIZED => /* $event->nfse() */,
    FiscalNfseSdkWebhookEventTypeEnum::NFSE_CANCELED => /* $event->nfse() */,
    FiscalNfseSdkWebhookEventTypeEnum::PROVIDER_ISSUER_BLOCKED => /* $event->providerIssuerBlocked() */,
    default => null, // tipo novo: responda 2xx e ignore
};

return response('', 204);
```

Passe sempre o corpo **bruto** (`$request->getContent()`). A verificação confere assinatura (HMAC-SHA256), horário e `id`, e `nfse()`, `certificate()`, `providerCircuit()` e `providerIssuerBlocked()` devolvem o `data` tipado.

## Testes no seu projeto

```php
$fake = FiscalNfseSdk::fake();                                   // nada sai para a rede
$fake->respondWithError('nfseCreate', 'FNS-2001', 409);
$fake->respond('nfseCreate', ['nfse' => ['public_id' => '01J...', 'status' => 'PENDING']]);

// ... exercita o produto ...

$this->assertSame(2, $fake->callCount('nfseCreate'));
$this->assertSame('pedido-10', $fake->lastInput('nfseCreate')->reference);
$this->assertSame(['id' => 'acme:user:7', 'name' => 'Ana'], $fake->lastActor('nfseCreate'));
```

Sem nada programado, toda operação responde um sucesso plausível com o status real da operação. `respond()` recusa na hora um DTO de classe diferente da que a operação retorna.

## Uso fora do Laravel

```php
$nfse = FiscalNfseSdkClientFactory::make(['base_url' => '...', 'token' => '...']);
```

## Decisões de projeto

- **DTOs gerados:** a árvore da NFS-e (emissão e consulta) e os enums são gerados a partir do próprio Fiscal-nfse (`tools/sync`), com as mesmas regras de formato do `NfseCreateRequest`. Gateways, resultados, filtros, upserts e o fake são código escrito à mão.
- **Transporte:** o `PzRequest` é criado a cada chamada, para que header, corpo e query não vazem de uma chamada para a outra.
- **Sem retry:** retry é política do produto. O SDK diz se vale a pena (`isRetryable()`) e garante que repetir uma emissão é seguro.
- **Validação local:** o DTO montado com `new` é validado antes de sair. A falha volta como `FNS-3001` com o caminho do campo, sem ir à rede.
- **Log:** nos DTOs de entrada, `toArray()`/`toJson()` mascaram senha e PFX. O resultado de arquivo mostra só o tamanho do conteúdo.

## Desenvolvimento

```bash
composer install
composer test               # Unit + Features, sem rede
composer test:integration   # opcional, contra uma API real (só leitura)
composer sync               # re-gera enums/DTOs a partir do fiscal-nfse (../fiscal-nfse)
python3 docs/site/src/build.py   # monta a documentação
```

A suíte roda sem rede: o HTTP é falsificado no nível do `PzRequestInterface`. Detalhes em [Manutenção do SDK](docs/site/index.html#maintenance).

## Versões e publicação

`master` recebe o desenvolvimento. Um push em `production` roda os testes e, passando, cria a próxima tag de patch e a release no GitHub (a primeira é `v1.0.0`). Para subir minor ou major, crie e envie a tag à mão uma vez (`git tag v1.1.0 && git push origin v1.1.0`). Os patches seguintes partem dela.
