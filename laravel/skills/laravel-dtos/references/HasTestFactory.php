<?php

declare(strict_types=1);

namespace App\Data\Concerns;

use Database\Factories\Data\DataTestFactory;

trait HasTestFactory
{
    /**
     * @return DataTestFactory<static>
     */
    public static function testFactory(): DataTestFactory
    {
        return DataTestFactory::forDataClass(static::class);
    }
}
