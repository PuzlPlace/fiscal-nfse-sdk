# Identidade do git — obrigatória

Todo commit, amend, rebase, merge, tag e push deste repositório usa **somente** esta
identidade, como autor e como committer:

```
leonampuzlplace <93662284+leonampuzlplace@users.noreply.github.com>
```

- Antes de commitar, confira `git config user.name && git config user.email`. Se estiver
  diferente, corrija no config **local** do repositório, nunca no global:
  `git config user.name "leonampuzlplace" && git config user.email "93662284+leonampuzlplace@users.noreply.github.com"`.
- Nunca adicione Claude como autor, coautor ou contributor: sem `Co-Authored-By`, sem
  "Generated with Claude Code" em commit, PR, issue ou descrição.
