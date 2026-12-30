# Coordinate

The whole value object the skill's example sketches: constructor validation, a named constructor that parses its string form back, equality at a stated precision, and the `Castable` hook to [CoordinateCast](../SKILL.md#casting-onto-a-model).

```php
<?php

declare(strict_types=1);

namespace App\Values;

use App\Casts\CoordinateCast;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;
use Stringable;

readonly class Coordinate implements Castable, Stringable
{
    /** Decimal places, about 1cm: the precision two coordinates are compared at. */
    private const int PRECISION = 7;

    public function __construct(
        public float $latitude,
        public float $longitude,
    ) {
        throw_unless(
            $latitude >= -90 && $latitude <= 90,
            InvalidArgumentException::class,
            "Latitude must be between -90 and 90, {$latitude} given.",
        );

        throw_unless(
            $longitude >= -180 && $longitude <= 180,
            InvalidArgumentException::class,
            "Longitude must be between -180 and 180, {$longitude} given.",
        );
    }

    public function __toString(): string
    {
        return "{$this->latitude},{$this->longitude}";
    }

    public static function fromString(string $value): self
    {
        throw_unless(
            preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $value, $matches),
            InvalidArgumentException::class,
            "\"{$value}\" is not a latitude,longitude pair.",
        );

        return new self((float) $matches[1], (float) $matches[2]);
    }

    /**
     * @param  array<string>  $arguments
     * @return class-string<CastsAttributes<self, mixed>>
     */
    public static function castUsing(array $arguments): string
    {
        return CoordinateCast::class;
    }

    public function equals(self $other): bool
    {
        return round($this->latitude, self::PRECISION) === round($other->latitude, self::PRECISION)
            && round($this->longitude, self::PRECISION) === round($other->longitude, self::PRECISION);
    }

    public function distanceInKmTo(self $other): float
    {
        // the haversine distance between the two points
    }
}
```
