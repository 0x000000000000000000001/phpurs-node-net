<?php
declare(strict_types=1);

namespace Node\Net;

function isIPImpl(string $input): int
{
    if (\filter_var($input, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV4) !== false) {
        return 4;
    }
    if (\filter_var($input, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV6) !== false) {
        return 6;
    }
    return 0;
}

function isIPv4(string $input): bool
{
    return \filter_var($input, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV4) !== false;
}

function isIPv6(string $input): bool
{
    return \filter_var($input, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV6) !== false;
}
