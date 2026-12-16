<?php

declare(strict_types=1);

namespace Tests\Concerns;

/**
 * Marks the tests that create tenants and work inside them, so they commit what they write.
 */
trait EntersTenants
{
    protected function entersTenants(): bool
    {
        return true;
    }
}
