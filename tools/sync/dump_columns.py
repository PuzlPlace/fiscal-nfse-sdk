#!/usr/bin/env python3
"""Imprime em JSON o comentário de cada coluna das migrations do fiscal-nfse.

    python3 tools/sync/dump_columns.py /caminho/do/fiscal-nfse > tools/sync/snapshot/columns.json

As migrations documentam cada coluna com a tag do leiaute (`[B04 natOp] Natureza da operação`):
é a melhor descrição de campo que existe, e vira o docblock dos DTOs gerados. Leitura do
fonte, sem banco: `{tabela: {coluna: comentário}}`.
"""
import json
import pathlib
import re
import sys

root = pathlib.Path(sys.argv[1] if len(sys.argv) > 1 else '../fiscal-nfse')
create = re.compile(r"Schema::(?:create|table)\(\s*'([a-z0-9_]+)'")
column = re.compile(r"\$table->\w+\(\s*'([a-z0-9_]+)'[^;]*?->comment\(\s*'((?:[^'\\]|\\.)*)'\s*\)", re.S)

out = {}
for path in sorted((root / 'database' / 'migrations').glob('*.php')):
    src = path.read_text(encoding='utf-8')
    starts = [(m.start(), m.group(1)) for m in create.finditer(src)]
    for i, (pos, table) in enumerate(starts):
        end = starts[i + 1][0] if i + 1 < len(starts) else len(src)
        for col, comment in column.findall(src[pos:end]):
            out.setdefault(table, {})[col] = comment.replace("\\'", "'").replace('\\\\', '\\')

json.dump(out, sys.stdout, ensure_ascii=False, indent=2, sort_keys=True)
print()
