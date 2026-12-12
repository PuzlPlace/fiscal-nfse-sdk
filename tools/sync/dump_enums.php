<?php

declare(strict_types=1);

/*
| php dump_enums.php 'App\...\FooEnum' ['App\...\BarEnum' ...]
|
| Imprime, por enum, os cases (nome, valor, docblock) e o rótulo traduzido de `title()`
| quando o enum o tiver — o rótulo vira o `label()` do enum gerado no SDK.
*/

require __DIR__.'/bootstrap.php';

$out = [];

foreach (array_slice($argv, 1) as $class) {
    $reflection = new ReflectionEnum($class);
    $cases = [];

    foreach ($reflection->getCases() as $case) {
        $value = $case->getValue();
        $title = null;
        if (method_exists($value, 'title')) {
            try {
                $title = $value->title();
            } catch (Throwable) {
            }
        }

        $cases[] = [
            'name' => $case->getName(),
            'value' => $case->getBackingValue(),
            'doc' => $case->getDocComment() ?: null,
            'title' => $title,
        ];
    }

    $out[$class] = [
        'backing' => (string) $reflection->getBackingType(),
        'doc' => $reflection->getDocComment() ?: null,
        'cases' => $cases,
    ];
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
