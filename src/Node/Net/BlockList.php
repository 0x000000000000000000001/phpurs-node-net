<?php
declare(strict_types=1);

namespace Node\Net\BlockList;

// TODO: This FFI module is currently a stub to allow compilation.
// If you need actual implementations, PRs are very welcome!

function addAddressImpl(mixed $bl, mixed $addr, string $ty): void {}

function addRangeImpl(mixed $bl, mixed $start, mixed $end, mixed $ty): void {}

function addSubnetImpl(mixed $bl, mixed $net, int $prefix, mixed $ty): void {}

function checkImpl(mixed $bl, mixed $addr, mixed $ty): bool
{
    return false;
}

function rulesImpl(mixed $bl): array
{
    return [];
}
