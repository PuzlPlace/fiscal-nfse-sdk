<?php

declare(strict_types=1);

/*
| php dump_dtos.php 'App\...\RaizDto' ['App\...\OutraRaiz' ...]
|
| Percorre o grafo de DTOs a partir das raízes (seguindo os #[DtoAttribute] e os tipos de
| classe) e imprime, por classe, as propriedades públicas com tipo, nulabilidade, DTO/enum
| alvo e o docblock — é de onde o gerador tira nomes, aninhamento e documentação.
*/

require __DIR__.'/bootstrap.php';

$queue = array_slice($argv, 1);
$out = [];

while (($class = array_shift($queue)) !== null) {
    if (isset($out[$class])) {
        continue;
    }

    $reflection = new ReflectionClass($class);
    $props = [];

    foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
        if ($property->isStatic()) {
            continue;
        }

        $type = $property->getType();
        $typeName = $type instanceof ReflectionNamedType ? $type->getName() : (string) $type;
        $dto = null;
        $enum = null;

        foreach ($property->getAttributes() as $attribute) {
            $args = $attribute->getArguments();
            if (str_ends_with($attribute->getName(), 'DtoAttribute')) {
                $dto = $args[0] ?? $args['class'] ?? $args['namespace'] ?? null;
            }
            if (str_ends_with($attribute->getName(), 'EnumAttribute')) {
                $enum = $args[0] ?? $args['class'] ?? null;
            }
        }

        if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
            if (enum_exists($typeName)) {
                $enum ??= $typeName;
            } elseif (class_exists($typeName)) {
                $dto ??= $typeName;
            }
        }

        if ($dto !== null) {
            $queue[] = $dto;
        }

        $props[] = [
            'name' => $property->getName(),
            'type' => $typeName,
            'nullable' => $type?->allowsNull() ?? true,
            'dto' => $dto,
            'enum' => $enum,
            'doc' => $property->getDocComment() ?: null,
        ];
    }

    $out[$class] = ['doc' => $reflection->getDocComment() ?: null, 'props' => $props];
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
