<?php

declare(strict_types=1);

/*
| Sobe o fiscal-nfse (sem HTTP nem banco) para os dumpers lerem as classes por reflexão.
| O caminho vem de FISCAL_NFSE_PATH (padrão: ../fiscal-nfse ao lado do SDK).
*/

$path = getenv('FISCAL_NFSE_PATH') ?: dirname(__DIR__, 3).'/fiscal-nfse';

if (! is_file($path.'/vendor/autoload.php')) {
    fwrite(STDERR, "fiscal-nfse nao encontrado em {$path} (defina FISCAL_NFSE_PATH)\n");
    exit(1);
}

chdir($path);
require $path.'/vendor/autoload.php';
$app = require $path.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
