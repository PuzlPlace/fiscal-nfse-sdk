#!/usr/bin/env python3
"""Gera os enums e os DTOs espelho do fiscal-nfse a partir de tools/sync/snapshot/.

    python3 tools/sync/generate.py              gera em src/
    python3 tools/sync/generate.py --check      só confere se src/ está em dia (exit 1 se não)
    python3 tools/sync/generate.py --list-enums imprime os enums da API que o SDK espelha

O snapshot é produzido pelo sync.sh (dumpers PHP rodando dentro do fiscal-nfse). Separar
"ler a API" de "escrever o SDK" deixa o gerador rodar sem PHP e o diff do snapshot mostra,
no PR, exatamente o que mudou no contrato.

O que sai daqui é mecânico de propósito — nomes, tipos, aninhamento, regras de formato e
rótulos idênticos aos da API. Comportamento (gateways, resultados, fake) é escrito à mão.
Arquivo gerado leva o cabeçalho GENERATED_MARK: não edite à mão, mude o gerador.
"""
import json
import pathlib
import re
import sys

HERE = pathlib.Path(__file__).resolve().parent
ROOT = HERE.parent.parent
SRC = ROOT / 'src'
SNAPSHOT = HERE / 'snapshot'

NS = 'Puzl\\FiscalNfseSdk'
PREFIX = 'FiscalNfseSdk'
GENERATED_MARK = 'Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.'

API = 'App\\Modules\\'

# ---------------------------------------------------------------- mapeamentos

# Enums do domínio que o SDK espelha (além dos alcançados pelos DTOs). Os de uso interno
# da API (decisão de idempotência, passo da linha do tempo, diário de XML...) ficam de fora.
EXTRA_ENUMS = [
    'App\\Shared\\Enums\\PaginateTypeEnum',
    'App\\Shared\\Enums\\UfEnum',
    'App\\Modules\\Fiscal\\Nfse\\Shared\\Enums\\NfseAttentionReasonEnum',
    'App\\Modules\\Fiscal\\Nfse\\Shared\\Enums\\NfseSubstCMotivoEnum',
    'App\\Modules\\Fiscal\\Provider\\Shared\\Enums\\ProviderCircuitStatusEnum',
    'App\\Modules\\Fiscal\\WebhookEvent\\Shared\\Enums\\WebhookEventTypeEnum',
    'App\\Modules\\Fiscal\\WebhookEvent\\Shared\\Enums\\WebhookDeliveryStatusEnum',
    'App\\Modules\\TaxReference\\Dataset\\Shared\\Enums\\DatasetCodeEnum',
    'App\\Modules\\TaxReference\\Dataset\\Features\\DatasetResolve\\Enums\\DatasetResolveWarningEnum',
    'App\\Modules\\TaxReference\\MunicipalParameter\\Shared\\Enums\\MunicipalParameterAgreementEnum',
]

# Enum da API -> nome no SDK, quando o nome curto não serve como está.
ENUM_RENAMES = {
    'App\\Modules\\TaxReference\\Dataset\\Shared\\Enums\\DatasetCodeEnum': 'TaxReferenceDatasetEnum',
    'App\\Modules\\TaxReference\\Dataset\\Features\\DatasetResolve\\Enums\\DatasetResolveWarningEnum': 'TaxReferenceResolveWarningEnum',
    'App\\Modules\\TaxReference\\MunicipalParameter\\Shared\\Enums\\MunicipalParameterAgreementEnum': 'TaxReferenceMunicipalAgreementStatusEnum',
}

# Cases que o SDK acrescenta ao espelho: valores reais do contrato que a API não
# modela como enum. (classe da API -> [(nome, valor, rótulo)])
EXTRA_CASES = {
    'App\\Modules\\Fiscal\\WebhookEvent\\Shared\\Enums\\WebhookEventTypeEnum': [
        ('WEBHOOK_TEST', 'webhook.test', 'Evento de teste (POST webhook-events/test). Nunca entra no outbox'),
    ],
}

# Descrição de cada enum no SDK. O docblock da API fala de coluna, CAS e cache — detalhe
# interno que não ajuda quem integra.
ENUM_DOCS = {
    'TpAmbEnum': 'Ambiente da NFS-e (`tpAmb`): 1 produção, 2 homologação (produção restrita).',
    'UfEnum': 'Unidade federada (sigla). `EX` = exterior.',
    'PaginateTypeEnum': 'Tipo de paginação das listagens que aceitam `paginate_type` (emitentes e tabelas de referência).',
    'NfseStatusEnum': 'Estado da NFS-e na API: `PENDING → SIGNED → SENT → AUTHORIZED | REJECTED`, mais cancelamento, substituição, bloqueio por ofício e descarte.',
    'NfseAttentionReasonEnum': 'Motivo do alerta `nfse.attention_required`: situação que nenhuma regra automática resolve e precisa de uma pessoa.',
    'NfseEventTypeEnum': 'Tipo de evento da NFS-e (`tpEvento`) que a API registra ou recebe do Ambiente Nacional.',
    'NfseEventStatusEnum': 'Estado de um evento da NFS-e (cancelamento, cancelamento por substituição, ofícios).',
    'NfseEventOriginEnum': 'Quem originou o evento: o integrador, pela API, ou o Ambiente Nacional (evento recebido).',
    'NfseAdviceEnum': 'O que fazer depois de uma resposta do provedor (`provider_result.advice`): nada, corrigir e reenviar, consultar, esperar ou chamar uma pessoa. A API já age sozinha nos casos automáticos, o campo serve para explicar o desfecho.',
    'NfseProviderEnum': 'Provedor que emite a NFS-e do emitente: o Ambiente Nacional ou um provedor municipal direto.',
    'NfseSubstCMotivoEnum': '[cMotivo] Motivo da substituição de uma NFS-e (`subst_c_motivo`).',
    'ProviderCircuitStatusEnum': 'Estado do disjuntor de um provedor de NFS-e num ambiente.',
    'WebhookEventTypeEnum': 'Tipo do evento de webhook (`type` do corpo e filtro `event_type` da listagem).',
    'WebhookDeliveryStatusEnum': 'Estado de uma tentativa de entrega de webhook.',
    'IssuerSeriesNumberingModeEnum': 'Quem numera a série da DPS: a API (`AUTO`) ou o integrador, com `n_dps` em cada emissão (`MANUAL`).',
    'IssuerCertificateStatusEnum': 'Situação de um certificado do emitente: só um fica `ACTIVE`.',
    'IssuerCertificateTypeEnum': 'Tipo do certificado digital.',
    'TaxReferenceDatasetEnum': 'Tabela de referência consultável em `taxReferenceList()`.',
    'TaxReferenceResolveWarningEnum': 'Aviso de um item de `taxReferenceResolve()`: dado que a resolução não encontrou ou simulou.',
    'TaxReferenceMunicipalAgreementStatusEnum': 'Situação do convênio do município na parametrização municipal da NFS-e.',
}

# Frases do docblock da API que falam da implementação, não do contrato.
INTERNAL_SENTENCE = re.compile(r'Substitui o|coluna|m[eé]todos|Cache|CAS|NfseEntity|t[eé]cnico|D-\d+|adapter|NfseLib|MySQL|INDICE|backing|case', re.I)

# DTOs de saída: classe da API -> (pasta em src/Features, nome no SDK, descrição).
# O que não estiver aqui e for alcançado a partir de NfseViewDto vai para Shared/Dtos/Nfse
# com o mesmo nome curto.
TR = API + 'TaxReference\\'
VIEW_TARGETS = {
    API + 'Fiscal\\Nfse\\Features\\NfseList\\Dtos\\NfseListDto':
        ('NfseList/Dtos', 'NfseListItemViewDto', 'Item da listagem de NFS-e: identificação, estado e valores principais. O objeto completo vem de `nfseFind()`.'),
    API + 'Fiscal\\Nfse\\Aggregates\\NfseEvent\\Features\\NfseEventList\\Dtos\\NfseEventListDto':
        ('Shared/Dtos/NfseEvent', 'NfseEventListItemViewDto', 'Evento da NFS-e (cancelamento 101101, cancelamento por substituição 105102, ofícios...) com o pedido, o estado e o retorno do Ambiente Nacional. É também o retorno de `nfseCancel()`.'),
    API + 'Fiscal\\Nfse\\Aggregates\\NfseEvent\\Features\\NfseEventList\\Dtos\\NfseEventLinksDto':
        ('Shared/Dtos/NfseEvent', 'NfseEventLinksViewDto', 'Rotas do evento: `xml` (só registrado); `null` enquanto o documento não existe.'),
    API + 'Fiscal\\Nfse\\Aggregates\\NfseTimeline\\Features\\NfseTimelineList\\Dtos\\NfseTimelineListDto':
        ('NfseTimeline/Dtos', 'NfseTimelineItemViewDto', 'Passo da linha do tempo da NFS-e: mudança de estado, decisão ou troca de XML com o provedor (`kind`). Os itens vêm do mais novo para o mais antigo.'),
    API + 'Configuration\\Issuer\\Features\\IssuerFind\\Dtos\\IssuerViewDto':
        ('Shared/Dtos/Issuer', 'IssuerViewDto', 'Emitente (prestador da DPS): identificação, regime, provedor, séries e metadados dos certificados (o ativo primeiro). PFX e senha nunca saem da API.'),
    API + 'Configuration\\Issuer\\Features\\IssuerFind\\Dtos\\IssuerSeriesViewDto':
        ('Shared/Dtos/Issuer', 'IssuerSeriesViewDto', 'Série da DPS do emitente num ambiente. `next_number` é o próximo número (`AUTO`) ou a marca d\'água (`MANUAL`).'),
    API + 'Configuration\\Issuer\\Aggregates\\IssuerCertificate\\Features\\IssuerCertificateFind\\Dtos\\IssuerCertificateViewDto':
        ('Shared/Dtos/Issuer', 'IssuerCertificateViewDto', 'Metadados de um certificado do emitente. PFX e senha nunca saem da API.'),
    API + 'Configuration\\Issuer\\Features\\IssuerList\\Dtos\\IssuerListDto':
        ('IssuerList/Dtos', 'IssuerListItemViewDto', 'Item da listagem de emitentes, sem endereço completo. O objeto completo vem de `issuerFind()`.'),
    API + 'Fiscal\\WebhookEvent\\Features\\WebhookEventList\\Dtos\\WebhookEventListDto':
        ('Shared/Dtos/Webhook', 'WebhookEventViewDto', 'Evento do outbox de webhooks com a última tentativa de entrega. `payload` é o corpo exato que o webhook leva.'),
    API + 'Fiscal\\WebhookEvent\\Features\\WebhookEventList\\Dtos\\WebhookEventLastDeliveryDto':
        ('Shared/Dtos/Webhook', 'WebhookDeliveryViewDto', 'Tentativa de entrega de um webhook.'),
    API + 'Fiscal\\WebhookEvent\\Features\\WebhookEventTest\\Dtos\\WebhookEventTestDto':
        ('WebhookEventTest/Dtos', 'WebhookTestViewDto', 'Resultado do envio de teste: o que o seu endpoint respondeu. `succeeded = false` não é erro da API.'),
    TR + 'Dataset\\Features\\DatasetVersions\\Dtos\\DatasetVersionDto':
        ('TaxReferenceVersions/Dtos', 'TaxReferenceDatasetViewDto', 'Versão atual de uma tabela de referência. Guarde a versão e só baixe a tabela de novo quando ela mudar.'),
    TR + 'Dataset\\Features\\DatasetResolve\\Dtos\\DatasetResolveItemResultDto':
        ('TaxReferenceResolve/Dtos', 'TaxReferenceResolveItemViewDto', 'Resultado de um item de `taxReferenceResolve()`, na mesma ordem e com a mesma `key` do pedido.'),
    TR + 'Dataset\\Features\\DatasetResolve\\Dtos\\DatasetResolveIbsCbsDto':
        ('TaxReferenceResolve/Dtos', 'TaxReferenceIbsCbsViewDto', 'IBS/CBS do item: alíquotas da União, da UF e do município de destino, e a classificação tributária.'),
    TR + 'Dataset\\Features\\DatasetResolve\\Dtos\\DatasetResolveClassificationDto':
        ('TaxReferenceResolve/Dtos', 'TaxReferenceClassificationViewDto', 'cClassTrib do item com os indicadores de grupo (do cClassTrib e do CST).'),
    TR + 'Dataset\\Features\\DatasetResolve\\Dtos\\DatasetResolveNfseServiceDto':
        ('TaxReferenceResolve/Dtos', 'TaxReferenceNfseServiceViewDto', 'Serviço da Lista Nacional da NFS-e (`c_trib_nac`) vigente na data do item. `incidence`: `EP`, `LP`, `ET` ou `null`.'),
    TR + 'Dataset\\Features\\DatasetResolve\\Dtos\\DatasetResolveParametersDto':
        ('TaxReferenceResolve/Dtos', 'TaxReferenceParametersViewDto', 'Parâmetros da lei vigentes na data do item: redutor de compras governamentais, retenções federais, limites do ISS e início do IBS/CBS na NFS-e e no Simples (`AAAA-MM-DD`).'),
    TR + 'MunicipalAgreement\\Features\\MunicipalAgreementFind\\Dtos\\MunicipalAgreementViewDto':
        ('TaxReferenceMunicipalAgreement/Dtos', 'TaxReferenceMunicipalAgreementViewDto', 'Convênio do município com a Sefin Nacional. `found = false` = município sem convênio. `stale = true` = cópia em cache devolvida porque o ADN falhou. `available = false` = sem cache e sem resposta: não leia como "não aderente".'),
    TR + 'MunicipalParameter\\Features\\MunicipalParameterFind\\Dtos\\MunicipalParameterViewDto':
        ('TaxReferenceMunicipalParameter/Dtos', 'TaxReferenceMunicipalParameterViewDto', 'Parametrização municipal do serviço (`c_trib_nac`) na competência: convênio, alíquota do ISS e benefícios. `available = false` = sem cache e sem resposta da Sefin (`agreement = unknown`).'),
}

# Tabela de cada raiz; as filhas herdam o nome da propriedade (= nome da tabela na API).
TABLE_ROOTS = {
    API + 'Fiscal\\Nfse\\Features\\NfseCreate\\Dtos\\NfseCreateDto': 'nfses',
    API + 'Fiscal\\Nfse\\Features\\NfseFind\\Dtos\\NfseViewDto': 'nfses',
    API + 'Fiscal\\Nfse\\Features\\NfseList\\Dtos\\NfseListDto': 'nfses',
    API + 'Fiscal\\Nfse\\Aggregates\\NfseEvent\\Features\\NfseEventList\\Dtos\\NfseEventListDto': 'nfse_events',
    API + 'Configuration\\Issuer\\Features\\IssuerFind\\Dtos\\IssuerViewDto': 'issuers',
    API + 'Configuration\\Issuer\\Features\\IssuerList\\Dtos\\IssuerListDto': 'issuers',
    API + 'Fiscal\\WebhookEvent\\Features\\WebhookEventList\\Dtos\\WebhookEventListDto': 'webhook_events',
}
# Filhas cujo nome de propriedade não é o da tabela.
TABLE_OVERRIDES = {'last_delivery': 'webhook_deliveries'}

NFSE_VIEW_ROOT = API + 'Fiscal\\Nfse\\Features\\NfseFind\\Dtos\\NfseViewDto'
NFSE_VIEW_DIR = 'Shared/Dtos/Nfse'
NFSE_CREATE_ROOT = API + 'Fiscal\\Nfse\\Features\\NfseCreate\\Dtos\\NfseCreateDto'
NFSE_CREATE_DIR = 'NfseCreate/Dtos'

# ------------------------------------------------------------------- utilidades


def short(fqcn):
    return fqcn.rsplit('\\', 1)[-1]


def camel(snake):
    head, *rest = snake.split('_')
    return head + ''.join(p[:1].upper() + p[1:] for p in rest)


def php_str(value):
    return "'" + str(value).replace('\\', '\\\\').replace("'", "\\'") + "'"


def php_num(value):
    if isinstance(value, float) and value.is_integer():
        return str(int(value))
    return repr(value) if isinstance(value, float) else str(value)


# Jargão interno da API (decisões D-nn, nomes de classe, "MICROSERVIÇO") que não ajuda quem integra.
SCRUB = [
    (re.compile(r'\s*\(D-\d+[^)]*\)'), ''),
    (re.compile(r'\s*[—-]+\s*D-\d+\b'), ''),
    (re.compile(r'MICROSERVI[ÇC]O:?\s*'), ''),
    (re.compile(r'base do alarme D-30/D-15/D-7'), 'base do alerta de vencimento (30, 15, 7 e 1 dia antes)'),
    (re.compile(r' = NfseLayoutProfileEnum da NfseLib'), ''),
    (re.compile(r' \(adapter Fake da NfseLib\)'), ''),
    (re.compile(r', na arvore da `NfseEntity`'), ''),
    (re.compile(r', por isso NOT NULL'), ''),
    (re.compile(r', D-\d+\)'), ')'),
    (re.compile(r' Toda transição é CAS( \(UPDATE \.\.\. WHERE status = esperado\))?\.'), ''),
    # Restos de CHECK constraint removida e camadas internas da API ("validado no Request/Entity").
    (re.compile(r'[ \t]*\((?:ex-ck_\w+:[\s*]+)?validado[\s*]+no[\s*]+Request/Entity\)'), ''),
    (re.compile(r'[\s*]+String[\s*]+e[\s*]+não[\s*]+ENUM:[\s*]+provedor[\s*]+novo[\s*]+não[\s*]+exige[\s*]+migration\.'), ''),
    (re.compile(r'[ \t]*\(o 4 = optante pendente da NT 009 entra por[\s*]+migration[\s*]+quando a Sefin publicar o XSD\)'), ''),
    (re.compile(r'aguardando o job( de (registro|emissão))?'), 'aguardando o envio'),
    (re.compile(r'reconsultar GET /dps/\{id\}'), 'a API consulta de novo'),
    (re.compile(r'`consultDps` antes de qualquer reenvio'), 'consultar a DPS antes de qualquer reenvio'),
    (re.compile(r' \(429/bloqueio de consumo: `retryAfterSeconds`; GET sem resposta\)'), ' (excesso de chamadas ou consulta sem resposta)'),
    (re.compile(r'[ \t]*\(`nfses\.rejection_advice`\)'), ''),
]


def scrub(text):
    for pattern, replacement in SCRUB:
        text = pattern.sub(replacement, text)
    return text


def doc_text(doc):
    """Texto de um docblock, sem os delimitadores, numa lista de linhas."""
    if not doc:
        return []
    body = scrub(re.sub(r'^/\*\*|\*/$', '', doc.strip()))
    lines = [scrub(re.sub(r'^\s*\*\s?', '', ln)).rstrip() for ln in body.split('\n')]
    lines = [ln.strip() if i == 0 else ln for i, ln in enumerate(lines)]
    # Tags (`@var array<NfsePartyViewDto>`...) citam classes da API, que não existem no SDK; o
    # gerador escreve as próprias.
    lines = [ln for ln in lines if not ln.lstrip().startswith('@')]
    while lines and not lines[0].strip():
        lines.pop(0)
    while lines and not lines[-1].strip():
        lines.pop()
    return lines


def docblock(lines, indent=''):
    lines = [w for ln in lines for w in (wrap(ln) if len(ln) > 96 and not ln.startswith('@') else [ln])]
    if not lines:
        return ''
    if len(lines) == 1 and len(lines[0]) < 100:
        return '%s/** %s */\n' % (indent, lines[0])
    out = [indent + '/**']
    out += [(indent + ' * ' + ln).rstrip() for ln in lines]
    out.append(indent + ' */')
    return '\n'.join(out) + '\n'


def wrap(text, width=96):
    words, lines, cur = text.split(), [], ''
    for w in words:
        if cur and len(cur) + 1 + len(w) > width:
            lines.append(cur)
            cur = w
        else:
            cur = (cur + ' ' + w).strip()
    if cur:
        lines.append(cur)
    return lines


def first_paragraph(doc):
    para = []
    for ln in doc_text(doc):
        if not ln.strip():
            if para:
                break
            continue
        para.append(ln.strip())
    return ' '.join(para)


def load(name):
    return json.loads((SNAPSHOT / name).read_text(encoding='utf-8'))


class Out:
    """Acumula os arquivos a escrever e confere o --check."""

    def __init__(self):
        self.files = {}

    def add(self, rel, content):
        if rel in self.files:
            sys.exit('arquivo gerado duas vezes: %s' % rel)
        self.files[rel] = content

    def flush(self, check):
        stale = []
        for rel, content in sorted(self.files.items()):
            path = SRC / rel
            current = path.read_text(encoding='utf-8') if path.exists() else None
            if current == content:
                continue
            stale.append(rel)
            if not check:
                path.parent.mkdir(parents=True, exist_ok=True)
                with path.open('w', encoding='utf-8', newline='\n') as fh:
                    fh.write(content)
        # Gerado que sumiu do contrato: apaga, para o SDK não carregar classe órfã.
        for path in SRC.rglob('*.php'):
            rel = path.relative_to(SRC).as_posix()
            if rel not in self.files and GENERATED_MARK in path.read_text(encoding='utf-8'):
                stale.append(rel + ' (órfão)')
                if not check:
                    path.unlink()
        return stale


# ------------------------------------------------------------------------ enums


class Enums:
    def __init__(self, data):
        self.data = data

    @staticmethod
    def sdk_name(api_class):
        return PREFIX + ENUM_RENAMES.get(api_class, short(api_class))

    @staticmethod
    def fqcn(api_class):
        return NS + '\\Enum\\' + Enums.sdk_name(api_class)

    def generate(self, out):
        for api_class, enum in sorted(self.data.items()):
            name = self.sdk_name(api_class)
            base = ENUM_RENAMES.get(api_class, short(api_class))
            description = ENUM_DOCS.get(base) or self.description(enum['doc'])
            if not description:
                sys.exit('enum sem descrição (preencha ENUM_DOCS): %s' % base)

            cases = [(c['name'], c['value'], self.label(c)) for c in enum['cases']]
            cases += EXTRA_CASES.get(api_class, [])
            backing = enum['backing']
            lit = (lambda v: str(v)) if backing == 'int' else php_str

            body = []
            for cname, value, label in cases:
                body.append('    /** %s */\n    case %s = %s;\n' % (label, cname, lit(value)))

            labels = '\n'.join('            self::%s => %s,' % (c, php_str(l)) for c, _, l in cases)
            doc = wrap(description) + ['', 'Espelho de `%s`.' % short(api_class), GENERATED_MARK]

            content = (
                '<?php\n\ndeclare(strict_types=1);\n\nnamespace %s\\Enum;\n\n%senum %s: %s\n{\n%s\n'
                '    /** Rótulo em português, pronto para exibir ao usuário. */\n'
                '    public function label(): string\n    {\n        return match ($this) {\n%s\n        };\n    }\n}\n'
            ) % (NS, docblock(doc), name, backing, '\n'.join(body), labels)
            out.add('Enum/%s.php' % name, content)

    @staticmethod
    def description(doc):
        """Primeiro parágrafo do docblock da API, sem as frases sobre implementação."""
        para = []
        for ln in doc_text(doc):
            if not ln.strip():
                if para:
                    break
                continue
            para.append(ln.strip())
        sentences = re.split(r'(?<=\.)\s+', ' '.join(para))
        return ' '.join(x for x in sentences if x and not INTERNAL_SENTENCE.search(x))

    @staticmethod
    def label(case):
        if case.get('title'):
            return scrub(case['title'].strip())
        text = ' '.join(doc_text(case.get('doc'))).strip()
        return text or case['name']


# ------------------------------------------------------------------ DTOs (base)


class DtoGen:
    """Base comum: nome/namespace de cada classe gerada e montagem do arquivo."""

    def __init__(self, graph, targets):
        self.graph = graph
        self.targets = targets          # api_class -> (dir, sdk_short_name, class_doc)

    def sdk_short(self, api_class):
        return PREFIX + self.targets[api_class][1]

    def namespace(self, api_class):
        return NS + '\\Features\\' + self.targets[api_class][0].replace('/', '\\')

    def fqcn(self, api_class):
        return self.namespace(api_class) + '\\' + self.sdk_short(api_class)

    def path(self, api_class):
        return 'Features/%s/%s.php' % (self.targets[api_class][0], self.sdk_short(api_class))

    def render(self, api_class, parent_fqcn, uses, class_doc, props, methods=''):
        ns = self.namespace(api_class)
        uses = sorted(u for u in set(uses) if u.rsplit('\\', 1)[0] != ns)
        use_block = ''.join('use %s;\n' % u for u in uses)
        return (
            '<?php\n\ndeclare(strict_types=1);\n\nnamespace %s;\n\n%s\n%sfinal class %s extends %s\n{\n%s%s}\n'
        ) % (ns, use_block, docblock(class_doc), self.sdk_short(api_class), short(parent_fqcn),
             '\n'.join(props), methods)


# --------------------------------------------------------------- DTOs de saída


class ViewGen(DtoGen):
    PARENT = NS + '\\Support\\FiscalNfseSdkDto'

    def __init__(self, graph, targets, columns):
        super().__init__(graph, targets)
        self.columns = columns

    def generate(self, out, enums):
        for api_class in self.targets:
            out.add(self.path(api_class), self.build(api_class, enums))

    def build(self, api_class, enums):
        cls = self.graph[api_class]
        uses = [self.PARENT]
        props, getters = [], []

        for p in cls['props']:
            doc = doc_text(p['doc']) or self.columns.get(api_class, p['name'])
            attr = ''
            if p['dto'] and p['type'] == 'array':
                target = self.fqcn(p['dto'])
                uses += [target, 'Puzl\\PzDto\\Attributes\\PzDtoAttribute']
                attr = '    #[PzDtoAttribute(%s::class)]\n' % short(target)
                doc = doc + ['', '@var array<int, %s>%s' % (short(target), '|null' if p['nullable'] else '')] if doc else \
                    ['@var array<int, %s>%s' % (short(target), '|null' if p['nullable'] else '')]
                decl = '?array $%s = null' % p['name'] if p['nullable'] else 'array $%s = []' % p['name']
            elif p['dto']:
                target = self.fqcn(p['dto'])
                uses.append(target)
                decl = '?%s $%s = null' % (short(target), p['name'])
            elif p['enum']:
                enum_fqcn = enums.fqcn(p['enum'])
                uses.append(enum_fqcn)
                enum_short = short(enum_fqcn)
                doc = doc + ['', 'Valor de %s; use `%sEnum()`.' % (enum_short, camel(p['name']))] if doc else \
                    ['Valor de %s; use `%sEnum()`.' % (enum_short, camel(p['name']))]
                decl = '?string $%s = null' % p['name']
                getters.append(
                    '\n    public function %sEnum(): ?%s\n    {\n        return $this->%s === null ? null : %s::tryFrom($this->%s);\n    }\n'
                    % (camel(p['name']), enum_short, p['name'], enum_short, p['name']))
            elif p['type'] == 'array':
                decl = 'array $%s = []' % p['name']
                if not doc:
                    doc = ['@var array<int|string, mixed>']
            elif p['type'] in ('string', 'int', 'bool', 'float'):
                decl = '?%s $%s = null' % (p['type'], p['name'])
            elif '|' in p['type']:
                decl = '%s $%s = null' % (self.nullable_union(p['type']), p['name'])
            else:
                sys.exit('tipo de saída não mapeado: %s::$%s (%s)' % (api_class, p['name'], p['type']))

            props.append('%s%s    public %s;\n' % (docblock(doc, '    '), attr, decl))

        class_doc = wrap(self.targets[api_class][2]) + ['']
        if getters:
            class_doc += [
                'Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o',
                'enum, ou `null` para um valor que esta versão do SDK ainda não conhece.',
                '',
            ]
        class_doc += ['Espelho de `%s`.' % short(api_class), GENERATED_MARK]
        return self.render(api_class, self.PARENT, uses, class_doc, props, ''.join(getters))

    @staticmethod
    def nullable_union(type_):
        parts = [t for t in type_.split('|') if t != 'null']
        return '|'.join(parts + ['null'])


# -------------------------------------------------------------- DTOs de entrada

DECIMAL = re.compile(r'^regex:/\^(-\?)?\\d\{1,(\d+)\}\(\\\.\\d\{1,(\d+)\}\)\?\$/$')
ULID = '/^[0-9A-HJKMNP-TV-Z]{26}$/'
DATETIME_UTC = '/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/'

V = 'Puzl\\PzDto\\Attributes\\Validation\\'


class InputGen(DtoGen):
    PARENT = NS + '\\Support\\FiscalNfseSdkInputDto'

    def __init__(self, graph, targets, rules, view_graph, view_targets, columns):
        super().__init__(graph, targets)
        self.columns = columns
        self.rules = rules
        self.view_graph = view_graph
        self.view_targets = view_targets
        self.paths = {}                 # api_class -> prefixo das chaves de regra
        self.used_rules = set()

    def walk(self, api_class, prefix):
        if api_class in self.paths:
            return
        self.paths[api_class] = prefix
        for p in self.graph[api_class]['props']:
            if p['dto'] and not self.prohibited(prefix + p['name']):
                key = prefix + p['name']
                self.walk(p['dto'], key + ('.*.' if p['type'] == 'array' else '.'))

    def generate(self, out, enums, root):
        self.walk(root, '')
        for api_class in self.paths:
            out.add(self.path(api_class), self.build(api_class, enums))
        unused = set(self.rules) - self.used_rules
        if unused:
            sys.exit('regras da API sem campo no DTO: %s' % ', '.join(sorted(unused)))

    def prohibited(self, key):
        """Campo que a API recusa (`prohibited`): existe no DTO dela, mas não no do SDK."""
        return 'prohibited' in self.rules.get(key, [])

    def view_doc(self, api_class, prop):
        """O docblock rico ([Hxx tag] ...) mora no DTO de saída de mesmo nome."""
        view_class = api_class.replace('\\NfseCreate\\', '\\NfseFind\\').replace('CreateDto', 'ViewDto')
        for p in self.view_graph.get(view_class, {}).get('props', []):
            if p['name'] == prop and p['doc']:
                return doc_text(p['doc'])
        return self.columns.get(api_class, prop)

    def build(self, api_class, enums):
        cls = self.graph[api_class]
        prefix = self.paths[api_class]
        uses = [self.PARENT]
        props = []

        for p in cls['props']:
            key = prefix + p['name']
            if key not in self.rules:
                sys.exit('campo sem regra na API: %s' % key)
            self.used_rules.add(key)
            rules = self.rules[key]
            if self.prohibited(key):
                continue
            attrs, decl, extra_doc = self.translate(api_class, p, rules, enums, uses)
            doc = self.view_doc(api_class, p['name'])
            if extra_doc:
                doc = doc + ([''] if doc else []) + extra_doc
            attr_line = '    #[%s]\n' % ', '.join(attrs) if attrs else ''
            props.append('%s%s    public %s;\n' % (docblock(doc, '    '), attr_line, decl))

        class_doc = self.class_doc(api_class) + [
            '',
            'As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API',
            'válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:',
            'voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.',
            '',
            'Espelho de `%s`.' % short(api_class),
            GENERATED_MARK,
        ]
        return self.render(api_class, self.PARENT, uses, class_doc, props)

    def class_doc(self, api_class):
        lines = doc_text(self.graph[api_class]['doc'])
        keep = []
        for ln in lines:
            if not ln.strip() or ln.startswith('Gerado a partir'):
                break
            keep.append(ln)
        return keep or [self.targets[api_class][2]]

    def translate(self, api_class, p, rules, enums, uses):
        name = p['name']
        parent = self.paths[api_class].rstrip('.')
        attrs, extra = [], []
        strs = [r for r in rules if isinstance(r, str)]
        enum_rule = next((r for r in rules if isinstance(r, dict) and 'enum' in r), None)
        # `required_with:<pai>` = obrigatório dentro do grupo. `required_with` de outro campo é
        # regra cruzada entre grupos: fica com a API.
        required = any(r == 'required' or (parent and r == 'required_with:' + parent) for r in strs)
        not_in = next((r[7:].split(',') for r in strs if r.startswith('not_in:')), [])
        is_list = p['type'] == 'array'
        decimal = next((DECIMAL.match(r) for r in strs if DECIMAL.match(r)), None)
        is_int = 'integer' in strs

        def use(attr):
            uses.append(V + attr)
            return attr

        if required:
            attrs.append(use('PzRequired'))

        handled = {'required', 'nullable', 'string', 'integer', 'numeric', 'array', 'boolean', 'present', 'distinct'}
        mins = [r for r in strs if r.startswith('min:')]
        maxs = [r for r in strs if r.startswith('max:')]
        lo = float(mins[0][4:]) if mins else None
        hi = float(maxs[0][4:]) if maxs else None

        for r in strs:
            if r in handled or r.startswith('required_with:') or r.startswith('min:') or r.startswith('max:'):
                continue
            if DECIMAL.match(r) or r.startswith('not_in:'):
                continue
            if r == 'email':
                attrs.append(use('PzIsEmail'))
            elif r.startswith('in:') and p['enum']:
                continue  # o tipo enum já restringe os valores
            elif r.startswith('regex:'):
                attrs.append('%s(%s)' % (use('PzMatches'), php_str(r[6:])))
            elif r.startswith('size:'):
                attrs.append('%s(min: %s, max: %s)' % (use('PzLength'), r[5:], r[5:]))
            elif r == 'date_format:Y-m-d':
                uses.append(V + 'PzIsDateStringFormat')
                attrs.append('%s(PzIsDateStringFormat::DATE)' % use('PzIsDateString'))
            elif r == 'date_format:Y-m-d\\TH:i:s\\Z':
                attrs.append('%s(%s)' % (use('PzMatches'), php_str(DATETIME_UTC)))
                extra.append('Formato: `AAAA-MM-DDThh:mm:ssZ`.')
            elif r.startswith('in:'):
                values = ', '.join(php_str(v.strip('"')) for v in r[3:].split(','))
                attrs.append('%s([%s])' % (use('PzIn'), values))
            elif r == 'ulid':
                attrs.append('%s(%s)' % (use('PzMatches'), php_str(ULID)))
            else:
                sys.exit('regra não mapeada em %s::$%s: %s' % (api_class, name, r))

        if p['dto'] and is_list:
            target = InputGen.fqcn(self, p['dto'])
            uses += [target, 'Puzl\\PzDto\\Attributes\\PzDtoAttribute']
            attrs.insert(0, 'PzDtoAttribute(%s::class)' % short(target))
            if lo is not None:
                attrs.append('%s(%s)' % (use('PzMin'), php_num(lo)))
            if hi is not None:
                attrs.append('%s(%s)' % (use('PzMax'), php_num(hi)))
            extra.append('@var array<int, %s>' % short(target))
            return attrs, 'array $%s = []' % name, extra

        if p['dto']:
            target = InputGen.fqcn(self, p['dto'])
            uses.append(target)
            return attrs, '?%s $%s = null' % (short(target), name), extra

        if enum_rule or p['enum']:
            enum_class = enum_rule['enum'] if enum_rule else p['enum']
            enum_fqcn = enums.fqcn(enum_class)
            uses.append(enum_fqcn)
            excluded = (enum_rule['except'] if enum_rule else []) + not_in
            if excluded:
                allowed = [c['value'] for c in enums.data[enum_class]['cases'] if str(c['value']) not in map(str, excluded)]
                attrs.append('%s([%s])' % (use('PzIn'), ', '.join((php_str(v) if isinstance(v, str) else str(v)) for v in allowed)))
            return attrs, '?%s $%s = null' % (short(enum_fqcn), name), extra

        if decimal:
            uses.append(NS + '\\Support\\Attributes\\FiscalNfseSdkDecimal')
            args = [decimal.group(2), decimal.group(3)]
            if decimal.group(1):
                args.append('signed: true')
            if lo is not None:
                args.append('min: ' + php_num(lo))
            if hi is not None:
                args.append('max: ' + php_num(hi))
            attrs.append('FiscalNfseSdkDecimal(%s)' % ', '.join(args))
            extra.append('Decimal%s: aceita int, float ou string (`"10.5"`) — vai à API como string com até %s casas.'
                         % (' (aceita negativo)' if decimal.group(1) else '', decimal.group(3)))
            return attrs, 'int|float|string|null $%s = null' % name, extra

        if is_int:
            if lo is not None:
                attrs.append('%s(%s)' % (use('PzMin'), php_num(lo)))
            if hi is not None:
                attrs.append('%s(%s)' % (use('PzMax'), php_num(hi)))
            return attrs, '?int $%s = null' % name, extra

        if 'boolean' in strs:
            return attrs, '?bool $%s = null' % name, extra

        if 'string' in strs:
            if lo is not None or hi is not None:
                parts = []
                if lo is not None:
                    parts.append('min: ' + php_num(lo))
                if hi is not None:
                    parts.append('max: ' + php_num(hi))
                attrs.append('%s(%s)' % (use('PzLength'), ', '.join(parts)))
            return attrs, '?string $%s = null' % name, extra

        sys.exit('campo sem tipo reconhecível: %s::$%s %s' % (api_class, name, rules))


# ---------------------------------------------------------------------- driver


def tree_targets(graph, root, folder, suffix_from, suffix_to, overrides=None):
    targets = {}
    queue = [root]
    while queue:
        cls = queue.pop(0)
        if cls in targets or cls not in graph:
            continue
        if overrides and cls in overrides:
            continue
        name = short(cls)
        targets[cls] = (folder, name.replace(suffix_from, suffix_to) if suffix_from else name, '')
        for p in graph[cls]['props']:
            if p['dto']:
                queue.append(p['dto'])
    return targets


def table_map(graph):
    """Classe -> tabela, descendo das raízes conhecidas pelo nome das propriedades."""
    tables = {}
    queue = [(cls, table) for cls, table in TABLE_ROOTS.items() if cls in graph]
    while queue:
        cls, table = queue.pop(0)
        if cls in tables:
            continue
        tables[cls] = table
        for p in graph[cls]['props']:
            if p['dto'] and p['dto'] in graph:
                queue.append((p['dto'], TABLE_OVERRIDES.get(p['name'], p['name'])))
    return tables


class ColumnDocs:
    def __init__(self, columns, *graphs):
        self.columns = columns
        self.tables = {}
        for graph in graphs:
            self.tables.update(table_map(graph))

    def get(self, api_class, prop):
        comment = self.columns.get(self.tables.get(api_class, ''), {}).get(prop)
        if not comment:
            return []
        text = scrub(comment.strip())
        return [text[:1].upper() + text[1:]]


def referenced_enums(*graphs):
    found = set()
    for graph in graphs:
        for cls in graph.values():
            for p in cls['props']:
                if p['enum']:
                    found.add(p['enum'])
    return found


def main():
    create_graph = load('nfse_create_dtos.json')
    view_graph = load('view_dtos.json')

    if '--list-enums' in sys.argv:
        names = referenced_enums(create_graph, view_graph) | set(EXTRA_ENUMS)
        print(' '.join(sorted(names)))
        return

    enums = Enums(load('enums.json'))
    missing = (referenced_enums(create_graph, view_graph) | set(EXTRA_ENUMS)) - set(enums.data)
    if missing:
        sys.exit('snapshot/enums.json desatualizado; faltam: %s' % ', '.join(sorted(missing)))

    out = Out()
    enums.generate(out)

    view_targets = dict(VIEW_TARGETS)
    for cls, (folder, name, doc) in tree_targets(view_graph, NFSE_VIEW_ROOT, NFSE_VIEW_DIR, None, None, VIEW_TARGETS).items():
        view_targets[cls] = (folder, name, doc)
    missing_views = set(view_graph) - set(view_targets)
    if missing_views:
        sys.exit('DTO de saída sem destino no SDK: %s' % ', '.join(sorted(missing_views)))
    for cls in view_targets:
        if not view_targets[cls][2]:
            view_targets[cls] = (view_targets[cls][0], view_targets[cls][1],
                                 first_paragraph(view_graph[cls]['doc']) or short(cls))
    columns = ColumnDocs(load('columns.json'), create_graph, view_graph)
    ViewGen(view_graph, view_targets, columns).generate(out, enums)

    create_targets = tree_targets(create_graph, NFSE_CREATE_ROOT, NFSE_CREATE_DIR, None, None)
    InputGen(create_graph, create_targets, load('nfse_create_rules.json'), view_graph, view_targets, columns) \
        .generate(out, enums, NFSE_CREATE_ROOT)

    check = '--check' in sys.argv
    stale = out.flush(check)
    if check:
        if stale:
            print('src/ desatualizado em relação ao snapshot:\n  ' + '\n  '.join(stale))
            sys.exit(1)
        print('ok: %d arquivos gerados em dia' % len(out.files))
    else:
        print('ok: %d arquivos gerados, %d alterados' % (len(out.files), len(stale)))


main()
