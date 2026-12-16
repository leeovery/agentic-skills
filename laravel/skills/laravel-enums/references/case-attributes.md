# Case attributes

The attribute, the trait that reads it, and the `Has{X}` trait an enum uses. Every other kind (`RemoteValue`, `DefaultCarrier`) has the same shape.

## The attribute

`app/Enums/Attributes/Label.php`:

```php
<?php

declare(strict_types=1);

namespace App\Enums\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS_CONSTANT)]
class Label
{
    public function __construct(public string $value) {}
}
```

## Reading it

`app/Enums/Concerns/ReadsCaseAttributes.php`, used by every `Has{X}` trait. With leeovery/enums installed, its `Attributes` trait replaces this one.

```php
<?php

declare(strict_types=1);

namespace App\Enums\Concerns;

use ReflectionEnumUnitCase;

trait ReadsCaseAttributes
{
    /**
     * @template T of object
     *
     * @param  class-string<T>  $attribute
     * @return T|null
     */
    protected function caseAttribute(string $attribute): ?object
    {
        $attributes = (new ReflectionEnumUnitCase($this, $this->name))->getAttributes($attribute);

        return ($attributes[0] ?? null)?->newInstance();
    }
}
```

## The trait

`app/Enums/Concerns/HasLabel.php`:

```php
<?php

declare(strict_types=1);

namespace App\Enums\Concerns;

use App\Enums\Attributes\Label;

trait HasLabel
{
    use ReadsCaseAttributes;

    public function label(): string
    {
        return $this->caseAttribute(Label::class)?->value ?? $this->name;
    }
}
```

## With leeovery/enums

When the project has leeovery/enums, `HasLabel` also feeds the package's `dropdown()`. It uses the package's `Dropdown` and `Labels`, and overrides `labels()` keyed by case name ([known-issues.md](known-issues.md) says why):

```php
trait HasLabel
{
    use Dropdown, Labels, ReadsCaseAttributes;

    /** @return array<string, string> */
    public static function labels(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->name => $case->label()])
            ->all();
    }

    public function label(): string
    {
        return $this->caseAttribute(Label::class)?->value ?? $this->name;
    }
}
```
