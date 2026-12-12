<?php

declare(strict_types=1);

/*
| php dump_rules.php 'App\...\FooRequest'
|
| Imprime em JSON as regras do FormRequest: strings ficam como estão; Rule::enum vira
| {enum, except}; Rule::in vira a string `in:...`; demais objetos (unique, regras próprias
| do servidor) viram {object: classe} — o gerador os ignora, porque dependem do banco.
*/

require __DIR__.'/bootstrap.php';

use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\In;

$request = new $argv[1]();
$out = [];

foreach ($request->rules() as $key => $rules) {
    $rules = is_string($rules) ? explode('|', $rules) : $rules;
    $out[$key] = array_map(static function (mixed $rule): mixed {
        if (is_string($rule) || $rule instanceof In) {
            return (string) $rule;
        }
        if ($rule instanceof Enum) {
            return [
                'enum' => (new ReflectionProperty($rule, 'type'))->getValue($rule),
                'except' => array_map(static fn (BackedEnum $case) => $case->value, (new ReflectionProperty($rule, 'except'))->getValue($rule)),
            ];
        }

        return ['object' => get_class($rule)];
    }, $rules);
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
