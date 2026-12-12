# FiscalNfseSdk

SDK PHP/Laravel do Fiscal-nfse (Puzl). Visão geral, instalação e uso no `README.md`; documentação
completa em `docs/site/` (fonte em `docs/site/src/`, guia em `docs/site/src/README.md`); como o
espelho do contrato da API é gerado em `tools/sync/` (página "Manutenção do SDK" da documentação).

## Regras de git — sempre

- **Toda operação de git deste projeto (commit, amend, rebase, merge, tag, push) usa a identidade
  `leonampuzlplace <93662284+leonampuzlplace@users.noreply.github.com>`.** Nunca outra.
  - Ela está no `git config` local do repositório (`user.name` / `user.email`). Antes de commitar,
    confira com `git config user.name && git config user.email`; se estiver diferente, corrija
    no config local — nunca no global.
  - Operações na API do GitHub (`gh`) também são feitas como `leonampuzlplace`.
- Nunca adicione Claude como autor, coautor ou contributor: sem `Co-Authored-By`, sem
  "Generated with Claude Code" em commit, PR, issue ou descrição.
- Branches: só `master` (padrão, integração) e `production` (estável). Push em `production` com o CI
  verde cria a tag e o release seguintes sozinho (`.github/workflows/tests.yml`) — nunca crie tag de
  patch à mão nem escreva versão no `composer.json`.
- O repositório é **público**: nada de token, `auth.json`, `.env` ou dado de cliente versionado.
  As dependências (`puzl/pzdto`, `puzl/pzrequest`) também são públicas; a CI usa o
  `GITHUB_TOKEN` do próprio job só para fugir do limite anônimo do GitHub.

## Antes de commitar

```bash
composer test                                  # dentro do container laradock-workspace-1
python3 tools/sync/generate.py --check         # espelho gerado em dia
python3 docs/site/src/build.py                 # documentação monta (e regenera o index.html)
```

Arquivos com "Gerado por tools/sync/generate.py" não se editam à mão: mude o gerador e rode-o.
