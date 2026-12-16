# Social sign-in

Signing people in through a provider with Socialite, Google as the example. Another provider changes the column, the driver name and where its verified flag sits; the rules stay the same.

## The column

```php
$table->string('google_id')->nullable()->unique();
```

Unique, so two people can never hold the same provider account, and a racing insert fails at the database. Hidden on the model with the other sign-in columns.

## The DTO and its transformer

```php
<?php

declare(strict_types=1);

namespace App\Data;

class GoogleUserData extends Data
{
    public function __construct(
        public string $googleId,
        public string $name,
        public string $email,
        public bool $emailVerified,
    ) {}
}
```

```php
<?php

declare(strict_types=1);

namespace App\Data\Transformers\Web;

use App\Data\GoogleUserData;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Laravel\Socialite\AbstractUser;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class GoogleUserDataTransformer
{
    public static function fromSocialiteUser(SocialiteUser $user): GoogleUserData
    {
        $email = Str::lower((string) $user->getEmail());

        return new GoogleUserData(
            googleId: (string) $user->getId(),
            name: $user->getName() ?? Str::before($email, '@'),
            email: $email,
            emailVerified: $user instanceof AbstractUser && Arr::get($user->getRaw(), 'email_verified') === true,
        );
    }
}
```

Socialite's user has no common verified flag. Google puts `email_verified` in the raw payload; other providers differ (GitHub's provider already picks the primary verified address), so read the one the provider documents. Anything but an explicit `true` counts as unverified.

## The action

```php
<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Data\GoogleUserData;
use App\Exceptions\GoogleSignInException;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Finds the person a Google account signs in as: by the account's Google id, then by its email, or makes them.
 *
 * Linking by email relies on every stored email being either proven, by its verification link or by Google, or an
 * unverified claim that Google's owner of the address wins. Changing an email must verify the new one before storing
 * it.
 */
class FindOrCreateUserFromGoogleAction
{
    public function __construct(
        private readonly EndUserSessionsAction $endUserSessionsAction,
    ) {}

    public function __invoke(GoogleUserData $data): User
    {
        $this->guard($data);

        return $this->find($data) ?? $this->create($data);
    }

    private function guard(GoogleUserData $data): void
    {
        throw_unless($data->emailVerified, GoogleSignInException::cannotSignInWithUnverifiedEmail());
    }

    private function find(GoogleUserData $data): ?User
    {
        return User::query()->firstWhere('google_id', $data->googleId) ?? $this->linkByEmail($data);
    }

    private function linkByEmail(GoogleUserData $data): ?User
    {
        $user = User::query()->firstWhere('email', $data->email);

        return $user instanceof User ? $this->link($user, $data) : null;
    }

    private function link(User $user, GoogleUserData $data): User
    {
        throw_if(
            filled($user->google_id) && $user->google_id !== $data->googleId,
            GoogleSignInException::cannotSignInWithAnotherGoogleAccount(),
        );

        return DB::transaction(function () use ($user, $data): User {
            if (! $user->hasVerifiedEmail()) {
                $this->claim($user);
            }

            $user->update(['google_id' => $data->googleId]);

            return $user;
        });
    }

    /**
     * Google has proved the address is this person's, so whoever signed up with it unverified loses the password
     * they chose and every session they hold.
     */
    private function claim(User $user): void
    {
        $user->update([
            'email_verified_at' => now(),
            'password' => null,
        ]);

        ($this->endUserSessionsAction)($user);
    }

    /**
     * Another request may make the same person between the search and this insert; the database refuses the second,
     * and the search then finds the first.
     */
    private function create(GoogleUserData $data): User
    {
        try {
            return User::query()->withSavepointIfNeeded(fn (): User => User::query()->create([
                'name' => $data->name,
                'email' => $data->email,
                'google_id' => $data->googleId,
                'email_verified_at' => now(),
            ]));
        } catch (UniqueConstraintViolationException $exception) {
            return $this->find($data) ?? throw $exception;
        }
    }
}
```

- A verified account with the same email links and keeps its password and sessions: its owner proved the address already.
- `withSavepointIfNeeded()` matters when the insert runs inside an open transaction (a test's, or a caller's): Postgres aborts the whole transaction on a failed insert unless it was inside a savepoint, and the second `find()` would fail with it. Sign-up's `CreateUserAction` catches the same way, and turns the refusal into a field error instead ([fortify.md](fortify.md)).

## The exception

One class, a factory per failure ([laravel-exceptions](../../laravel-exceptions/SKILL.md)). A person's own failure (an unverified email, a second Google account) is a 4xx and isn't reported; a failure on the provider's side or the app's is a 5xx with its cause chained, and is. Each renders as a redirect back to sign-in with its message under one error key, so the sign-in page shows it beside the provider's button:

```php
public static function cannotSignInWithUnverifiedEmail(): self
{
    return new self("Google hasn't verified the email address on that account, so it can't be used to sign in. Verify it with Google, or use another account.", 422);
}

public static function cannotSignInWithAnotherGoogleAccount(): self
{
    return new self('That email belongs to an account already linked to a different Google account. Sign in with that Google account, or with your email and password.', 409);
}

public static function failedToSignIn(?Throwable $previous = null): self
{
    return new self('Something went wrong on the way back from Google. Please try again.', 502, $previous);
}

/**
 * The provider's own error code goes to the report's context, never to the person.
 */
public static function failedToSignInAtGoogle(string $error): self
{
    return tap(self::failedToSignIn(), function (self $exception) use ($error): void {
        $exception->context = ['google_error' => $error];
    });
}

public function render(): RedirectResponse
{
    return to_route('login')->withErrors(['google' => $this->getMessage()]);
}
```

## The controllers and routes

```php
<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;

class RedirectToGoogleController extends Controller
{
    public function __invoke()
    {
        return Socialite::driver('google')->redirect();
    }
}
```

```php
<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers;

use App\Actions\User\FindOrCreateUserFromGoogleAction;
use App\Data\Transformers\Web\GoogleUserDataTransformer;
use App\Exceptions\GoogleSignInException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class GoogleCallbackController extends Controller
{
    public function __invoke(Request $request, FindOrCreateUserFromGoogleAction $findOrCreateUserFromGoogleAction)
    {
        $googleUser = $this->googleUser($request);

        if (! $googleUser instanceof SocialiteUser) {
            return to_route('login');
        }

        $user = $findOrCreateUserFromGoogleAction(GoogleUserDataTransformer::fromSocialiteUser($googleUser));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /**
     * None when the person cancelled at Google, or came back to a sign-in this session no longer expects, as the back
     * button or an expired session brings them.
     */
    private function googleUser(Request $request): ?SocialiteUser
    {
        if ($request->query('error') === 'access_denied') {
            return null;
        }

        throw_if($request->filled('error'), GoogleSignInException::failedToSignInAtGoogle($request->string('error', strict: true)->value()));

        try {
            return Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return null;
        } catch (Throwable $exception) {
            throw GoogleSignInException::failedToSignIn($exception);
        }
    }
}
```

`Auth::login()` fires `Login`, so the session records the version of the model the action returned: after a claim, the new one.

```php
Route::middleware('guest')->prefix('auth/google')->group(function (): void {
    Route::get('/', RedirectToGoogleController::class)
        ->name('google.redirect');
    Route::get('/callback', GoogleCallbackController::class)
        ->middleware(ThrottleRequests::using(RateLimiterName::GoogleSignIn))
        ->name('google.callback');
});
```

`RateLimiterName::GoogleSignIn` limits the callback per IP (`Limit::perMinute(30)->by($request->ip())`), beside the forms' limiters in [fortify.md](fortify.md). The credentials live in `config/services.php` under `google` (`client_id`, `client_secret`, `redirect`).

## Tests

The action's unit tests cover each path once: a new person, the provider id found before the email, a verified account linked with its password and version untouched, an unverified account claimed (password null, verified, version 2), the racing insert, and both refusals. The feature tests prove what only HTTP shows:

```php
function googleAccount(string $id, string $email, bool $emailVerified = true): SocialiteUser
{
    return (new SocialiteUser)
        ->setRaw(['sub' => $id, 'name' => 'Ada Lovelace', 'email' => $email, 'email_verified' => $emailVerified])
        ->map(['id' => $id, 'name' => 'Ada Lovelace', 'email' => $email]);
}

test('cannot stay signed in to an account Google has since claimed', function (): void {
    User::factory()->unverified()->create(['email' => 'ada@example.com']);
    post('/login', ['email' => 'ada@example.com', 'password' => 'password']);
    $squattersSession = session()->all();
    inANewBrowser();
    Socialite::fake('google', googleAccount('google-ada', 'ada@example.com'));

    get('/auth/google/callback');

    inANewBrowser();
    withSession($squattersSession)
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});

test('cannot stay signed in from a sign-in that passed its check as Google claimed the account', function (): void {
    $user = User::factory()->unverified()->create(['email' => 'ada@example.com']);
    $checkedBeforeTheClaim = User::query()->findOrFail($user->id);
    Socialite::fake('google', googleAccount('google-ada', 'ada@example.com'));
    get('/auth/google/callback');
    inANewBrowser();

    Auth::login($checkedBeforeTheClaim);
    asTheNextRequest();

    get('/')->assertRedirect('/login');
    assertGuest();
});

test('can return quietly to sign in from a Google sign-in this session no longer expects', function (): void {
    Exceptions::fake();
    Socialite::fake('google', fn (): never => throw new InvalidStateException);

    get('/auth/google/callback')
        ->assertRedirect('/login')
        ->assertSessionHasNoErrors();

    assertGuest();
    Exceptions::assertNothingReported();
});
```

Also in the feature file: a remember cookie set before the claim no longer signs in, a second Google account is refused with its message, a cancel at Google (`?error=access_denied`) returns quietly, any other `?error=` is reported, and the callback's throttle answers 429.
