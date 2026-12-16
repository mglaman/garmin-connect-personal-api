<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Tests;

use Psr\Clock\ClockInterface;

final class FrozenClock implements ClockInterface
{
    public function __construct(private readonly int $timestamp)
    {
    }

    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('@' . $this->timestamp);
    }
}
