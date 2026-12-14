<?php
declare(strict_types=1);

namespace Node\Net\SocketAddress;

// TODO: This FFI module is currently a stub to allow compilation.
// If you need actual implementations, PRs are very welcome!

function newImpl(object $options): \stdClass
{
    return new \stdClass();
}

function address(mixed $sa): string
{
    return '';
}

function familyImpl(mixed $sa): string
{
    return '';
}

function flowLabelImpl(mixed $sa): ?int
{
    return 0;
}

function port(mixed $sa): int
{
    return 0;
}
