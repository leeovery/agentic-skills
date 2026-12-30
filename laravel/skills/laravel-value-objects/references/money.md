# Money

Read when the domain stores, calculates or displays amounts of money.

## Rules

- **The app has its own `Money`, in `app/Values/`, with brick/money inside it.** `composer require brick/money`. It's still at 0.x, where any new minor version may break: with one class between it and the app, an upgrade changes one file. The arch test below keeps it there.
- **`Money` holds whole minor units and a currency code, nothing else.** brick's object is built when a method needs it, so a stored, queued or serialised amount never carries the package's internals.
- **Rounding is always asked for.** An amount that doesn't fit the currency throws unless the call names a `RoundingMode`. Never catch that error, or pass a mode to quiet it: which way to round is a decision of the domain's.
- **Round once, at the end.** Work with fractions through `exact()`, and come back through `Money::of()` with a mode.
- **Shared out with `allocate()`, never by dividing.** Three ways of £10.00 is 3.34, 3.33 and 3.33, which still adds up to £10.00.
- **Formatted at the edge**, where it's displayed. Everything before that carries `Money`.
- **Only the methods the app calls.** The class below is a start: add one, such as `negated()`, when something needs it, and leave out what nothing uses.
- **A price finer than the currency's smallest unit isn't `Money`.** A rate of 1.275p a unit is its own value object holding a `BigDecimal`, and what it comes to for a quantity is `Money`.

## The value

```php
<?php

declare(strict_types=1);

namespace App\Values;

use App\Casts\MoneyCast;
use Brick\Math\BigNumber;
use Brick\Math\BigRational;
use Brick\Math\RoundingMode;
use Brick\Money\AllocationMode;
use Brick\Money\Currency;
use Brick\Money\Money as BrickMoney;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use JsonSerializable;
use Stringable;

readonly class Money implements Castable, JsonSerializable, Stringable
{
    public function __construct(
        public int $minorAmount,
        public string $currency,
    ) {
        Currency::of($currency);
    }

    public function __toString(): string
    {
        return $this->format();
    }

    public static function of(BigNumber|int|string $amount, string $currency, RoundingMode $rounding = RoundingMode::Unnecessary): self
    {
        return self::fromBrick(BrickMoney::of($amount, $currency, roundingMode: $rounding));
    }

    public static function zero(string $currency): self
    {
        return new self(0, $currency);
    }

    /**
     * @param  iterable<self>  $amounts
     */
    public static function sum(iterable $amounts, string $currency): self
    {
        $total = self::zero($currency);

        foreach ($amounts as $amount) {
            $total = $total->plus($amount);
        }

        return $total;
    }

    /**
     * @param  array<string>  $arguments
     * @return class-string<CastsAttributes<self, mixed>>
     */
    public static function castUsing(array $arguments): string
    {
        return MoneyCast::class;
    }

    public function plus(self $other): self
    {
        return self::fromBrick($this->brick()->plus($other->brick()));
    }

    public function minus(self $other): self
    {
        return self::fromBrick($this->brick()->minus($other->brick()));
    }

    public function multipliedBy(BigNumber|int|string $by, RoundingMode $rounding = RoundingMode::Unnecessary): self
    {
        return self::fromBrick($this->brick()->multipliedBy($by, $rounding));
    }

    /**
     * Shares the amount out by ratio, to the last penny. Each share keeps its ratio's key.
     *
     * @template TKey of array-key
     *
     * @param  array<TKey, int>  $ratios
     * @return array<TKey, self>
     */
    public function allocate(array $ratios): array
    {
        $shares = $this->brick()->allocate(array_values($ratios), AllocationMode::FloorToLargestRemainder);

        return array_combine(array_keys($ratios), array_map(self::fromBrick(...), $shares));
    }

    public function exact(): BigRational
    {
        return $this->brick()->getAmount()->toBigRational();
    }

    public function equals(self $other): bool
    {
        return $this->currency === $other->currency && $this->minorAmount === $other->minorAmount;
    }

    public function isLessThan(self $other): bool
    {
        return $this->brick()->isLessThan($other->brick());
    }

    public function isGreaterThan(self $other): bool
    {
        return $this->brick()->isGreaterThan($other->brick());
    }

    public function format(string $locale = 'en_GB'): string
    {
        return $this->brick()->formatToLocale($locale);
    }

    /**
     * @return array{amount: int, currency: string}
     */
    public function jsonSerialize(): array
    {
        return ['amount' => $this->minorAmount, 'currency' => $this->currency];
    }

    private static function fromBrick(BrickMoney $money): self
    {
        return new self($money->getMinorAmount()->toInt(), $money->getCurrency()->getCurrencyCode());
    }

    private function brick(): BrickMoney
    {
        return BrickMoney::ofMinor($this->minorAmount, $this->currency);
    }
}
```

`Money::of('19.99', 'GBP')` takes what people type, and `new Money(1999, 'GBP')` what's stored. Under strict types a float is refused. `RoundingMode` and the number classes come from brick/math, which Laravel requires itself, so they may be used anywhere:

```php
$vat = $net->multipliedBy('0.2', RoundingMode::HalfUp);

$share = Money::of($total->exact()->multipliedBy($days)->dividedBy($daysInMonth), $total->currency, RoundingMode::HalfUp);
```

## The cast

```php
<?php

declare(strict_types=1);

namespace App\Casts;

use App\Values\Money;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\ComparesCastableAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * @implements CastsAttributes<Money, mixed>
 */
class MoneyCast implements CastsAttributes, ComparesCastableAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Money
    {
        if (is_null($value)) {
            return null;
        }

        /** @var array{amount: int, currency: string} $money */
        $money = json_decode((string) $value, true, flags: JSON_THROW_ON_ERROR);

        return new Money($money['amount'], $money['currency']);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if (is_null($value)) {
            return null;
        }

        if (! $value instanceof Money) {
            throw new InvalidArgumentException("The {$key} attribute must be a ".Money::class.'.');
        }

        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    // The database may lay the JSON out its own way, which alone doesn't make the model dirty.
    public function compare(Model $model, string $key, mixed $firstValue, mixed $secondValue): bool
    {
        $first = $this->get($model, $key, $firstValue, []);
        $second = $this->get($model, $key, $secondValue, []);

        return is_null($first) || is_null($second) ? $first === $second : $first->equals($second);
    }
}
```

The model casts to the value: `'total' => Money::class`. `compare()` is there because MySQL, and Postgres's `jsonb`, lay JSON out their own way: without it, reading an amount is enough to mark the model as changed.

One JSON column keeps the amount and its currency together. When amounts are summed, sorted or filtered in SQL, store them in two columns instead (`{key}_amount` as a bigint of minor units, `{key}_currency`) and have the cast read and write both, as `CoordinateCast` does in the [skill](../SKILL.md). It then needs no `compare()`.

## From a request

Validate the amount to the currency's decimals, and the currency against the ones the app takes, so what reaches `Money` always fits:

```php
'price' => ['required', 'decimal:0,2'],
'currency' => ['required', Rule::in(['GBP', 'EUR'])],
```

A `money()` request macro, registered with the app's other macros (see [laravel-providers](../../laravel-providers/SKILL.md)), then keeps it to one call: `$request->money('price', 'currency')`.

```php
Request::macro('money', function (string $amountKey = 'amount', string $currencyKey = 'currency'): ?Money {
    /** @var Request $this */
    return $this->filled($amountKey)
        ? Money::of($this->string($amountKey)->value(), $this->string($currencyKey)->value())
        : null;
});
```

`string()` turns a JSON number into the decimal string `Money::of()` expects.

## Keeping the package in one place

```php
arch('will keep brick/money inside Money')
    ->expect('Brick\Money')
    ->toOnlyBeUsedIn('App\Values\Money');
```
