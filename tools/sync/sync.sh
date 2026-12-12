#!/usr/bin/env sh
# Atualiza o espelho do contrato do fiscal-nfse no SDK:
#   1. os dumpers PHP leem o fiscal-nfse por reflexão e gravam tools/sync/snapshot/*.json;
#   2. o generate.py reescreve os enums e DTOs gerados em src/.
#
# Rode da raiz do SDK. PHP precisa enxergar o fiscal-nfse (FISCAL_NFSE_PATH; padrão ../fiscal-nfse):
#   tools/sync/sync.sh
#   PHP="docker exec -i -w /var/www/puzl/fiscal-nfse-sdk laradock-workspace-1 php" tools/sync/sync.sh
set -eu

PHP="${PHP:-php}"
DIR="tools/sync"
SNAP="$DIR/snapshot"

N='App\Modules\Fiscal\Nfse'
I='App\Modules\Configuration\Issuer'
F='App\Modules\Fiscal'
T='App\Modules\TaxReference'

mkdir -p "$SNAP"
python3 "$DIR/dump_columns.py" "${FISCAL_NFSE_PATH:-../fiscal-nfse}" > "$SNAP/columns.json"
$PHP "$DIR/dump_rules.php" "$N\Features\NfseCreate\Requests\NfseCreateRequest" > "$SNAP/nfse_create_rules.json"
$PHP "$DIR/dump_dtos.php" "$N\Features\NfseCreate\Dtos\NfseCreateDto" > "$SNAP/nfse_create_dtos.json"
$PHP "$DIR/dump_dtos.php" \
    "$N\Features\NfseFind\Dtos\NfseViewDto" \
    "$N\Features\NfseList\Dtos\NfseListDto" \
    "$N\Aggregates\NfseEvent\Features\NfseEventList\Dtos\NfseEventListDto" \
    "$N\Aggregates\NfseTimeline\Features\NfseTimelineList\Dtos\NfseTimelineListDto" \
    "$I\Features\IssuerFind\Dtos\IssuerViewDto" \
    "$I\Features\IssuerList\Dtos\IssuerListDto" \
    "$F\WebhookEvent\Features\WebhookEventList\Dtos\WebhookEventListDto" \
    "$F\WebhookEvent\Features\WebhookEventTest\Dtos\WebhookEventTestDto" \
    "$T\Dataset\Features\DatasetVersions\Dtos\DatasetVersionDto" \
    "$T\Dataset\Features\DatasetResolve\Dtos\DatasetResolveItemResultDto" \
    "$T\MunicipalAgreement\Features\MunicipalAgreementFind\Dtos\MunicipalAgreementViewDto" \
    "$T\MunicipalParameter\Features\MunicipalParameterFind\Dtos\MunicipalParameterViewDto" \
    > "$SNAP/view_dtos.json"

# shellcheck disable=SC2046 # a lista de enums é separada por espaço de propósito
$PHP "$DIR/dump_enums.php" $(python3 "$DIR/generate.py" --list-enums) > "$SNAP/enums.json"

python3 "$DIR/generate.py"
