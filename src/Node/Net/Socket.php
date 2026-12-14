<?php
declare(strict_types=1);

namespace Node\Net\Socket;

// TODO: This FFI module is currently a stub to allow compilation.
// If you need actual implementations (e.g. using Amphp for networking), PRs are very welcome!

function newImpl(object $o): \stdClass
{
    return new \stdClass();
}

function addressImpl(object $s): array
{
    return [
        'port' => 0,
        'family' => 'IPv4',
        'address' => '',
    ];
}

function bytesReadImpl(object $s): int
{
    return (int) ($s->bytesRead ?? 0);
}

function bytesWrittenImpl(object $s): int
{
    return (int) ($s->bytesWritten ?? 0);
}

function createConnectionImpl(object $o): \stdClass
{
    return new \stdClass();
}

function connectTcpImpl(object $s, object $o): object
{
    return $s;
}

function connectIpcImpl(object $s, string $p): object
{
    return $s;
}

function connectingImpl(object $s): bool
{
    return false;
}

function destroySoonImpl(object $s): void {}

function localAddressImpl(object $s): string
{
    return '';
}

function localPortImpl(object $s): int
{
    return 0;
}

function localFamilyImpl(object $s): string
{
    return '';
}

function pendingImpl(object $s): bool
{
    return false;
}

function refImpl(object $s): void {}

function remoteAddressImpl(object $s): string
{
    return '';
}

function remotePortImpl(object $s): int
{
    return 0;
}

function remoteFamilyImpl(object $s): string
{
    return '';
}

function resetAndDestroyImpl(object $s): void {}

function setKeepAliveImpl(object $s): void {}

function setKeepAliveBooleanImpl(object $s, bool $b): void {}

function setKeepAliveInitialDelayImpl(object $s, int $d): void {}

function setKeepAliveAllImpl(object $s, bool $b, int $d): void {}

function setNoDelayImpl(object $s): void {}

function setNoDelayBooleanImpl(object $s, bool $b): void {}

function setTimeoutImpl(object $s, float $msecs): void {}

function timeoutImpl(object $s): ?float
{
    return 0.0;
}

function unrefImpl(object $s): void {}

function readyStateImpl(object $s): string
{
    return 'open';
}
