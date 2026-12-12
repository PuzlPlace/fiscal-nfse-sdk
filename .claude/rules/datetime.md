---
description: Data/hora no contrato do Fiscal-nfse — tudo UTC-0 `Y-m-d\TH:i:s\Z`; hora local da UF só dentro do XML/DANFSe
---

# Data/hora — UTC-0 no contrato

O SDK espelha a regra do `fiscal-nfse` (`.claude/rules/datetime.md` de lá):

- **Entrada** (filtros `from`/`to`, `updated_since`): data/hora só em UTC `AAAA-MM-DDThh:mm:ssZ`
  (`Y-m-d\TH:i:s\Z`, sem fração). Offset (`-03:00`, `+00:00`) a API recusa com 422, e o DTO valida
  com `PzMatches('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/')`. Filtros `from`/`to` são inclusivos.
- **Saída** (views, listas, webhooks): toda data/hora chega em UTC `...Z`, inclusive as fiscais
  `dh_*` (`dh_emi`, `dh_proc`, `dh_evento`) e os prazos (`blocked_until`, `valid_until`).
- **Data sem hora** (`d_*`, `competence`, `date`): continua `AAAA-MM-DD`, sem fuso. `d_compet` é a
  data local da competência e não passa por conversão.
- Só quem exibe ao usuário (puzl-app) converte para a hora local. A hora local da UF (com offset)
  existe apenas dentro do XML da DPS e no DANFSe, montada pelo `fiscal-nfse`, nunca no contrato.

Ao escrever docblock, documentação ou exemplo: nada de "LITERAL", "LOCAL" ou `-03:00` em campo do
contrato. Exemplos sempre com `...Z`. A regra de formato da entrada gerada vem do
`tools/sync/generate.py` a partir do `UtcDateTime::RULE` do `NfseCreateRequest` (não edite o DTO
gerado à mão).
