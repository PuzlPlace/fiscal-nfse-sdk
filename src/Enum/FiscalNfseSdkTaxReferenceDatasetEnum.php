<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tabela de referência consultável em `taxReferenceList()`.
 *
 * Espelho de `DatasetCodeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkTaxReferenceDatasetEnum: string
{
    /** Aliquotas de CBS/IBS por ente */
    case IBS_CBS_RATES = 'ibs-cbs-rates';

    /** CST do IBS/CBS */
    case IBS_CBS_CSTS = 'ibs-cbs-csts';

    /** Catalogo cClassTrib do IBS/CBS */
    case IBS_CBS_CLASSIFICATIONS = 'ibs-cbs-classifications';

    /** Parametros da lei com data (Reforma, retencoes e limites da NFS-e) */
    case PARAMETERS = 'parameters';

    /** Lista Nacional de Servicos da NFS-e (cTribNac) */
    case NFSE_SERVICES = 'nfse-services';

    /** Nomenclatura Brasileira de Servicos */
    case NBS = 'nbs';

    /** Indicador da operacao (cIndOp) da NFS-e */
    case NFSE_IND_OPS = 'nfse-ind-ops';

    /** Correlacao cTribNac x NBS x cClassTrib x cIndOp (Anexo VIII) */
    case NFSE_CORRELATIONS = 'nfse-correlations';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::IBS_CBS_RATES => 'Aliquotas de CBS/IBS por ente',
            self::IBS_CBS_CSTS => 'CST do IBS/CBS',
            self::IBS_CBS_CLASSIFICATIONS => 'Catalogo cClassTrib do IBS/CBS',
            self::PARAMETERS => 'Parametros da lei com data (Reforma, retencoes e limites da NFS-e)',
            self::NFSE_SERVICES => 'Lista Nacional de Servicos da NFS-e (cTribNac)',
            self::NBS => 'Nomenclatura Brasileira de Servicos',
            self::NFSE_IND_OPS => 'Indicador da operacao (cIndOp) da NFS-e',
            self::NFSE_CORRELATIONS => 'Correlacao cTribNac x NBS x cClassTrib x cIndOp (Anexo VIII)',
        };
    }
}
