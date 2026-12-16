# The session version

Everything an app with web sessions needs so that a change of trust ends every session opened before it, on any session driver.

## The column

In the users migration (or a migration that adds it):

```php
$table->string('password')->nullable();
$table->rememberToken();
$table->unsignedInteger('session_version')->default(1);
```

`password` is nullable once social sign-in exists: a person made by a provider has none, and a claim clears one.

## The model

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Hidden(['password', 'remember_token', 'session_version'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /**
     * Where a session keeps the session version its person signed in with.
     */
    public const string SESSION_VERSION_KEY = 'session_version';

    /**
     * A person made in this request signs in with the version the database would give them.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'session_version' => 1,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'session_version' => 'integer',
        ];
    }
}
```

The key sits on the model beside the version, so the listener, the middleware and the test helper all read one constant. The `integer` cast keeps the middleware's strict comparison true whatever type the database driver hands back.

## Ending a person's sessions

```php
<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Str;

class EndUserSessionsAction
{
    public function __invoke(User $user): void
    {
        $user->increment('session_version', 1, ['remember_token' => Str::random(60)]);
    }
}
```

`increment()` writes both columns in one query and updates the instance it's called on, so a caller that goes on to sign this person in records the new version.

Every change of trust calls it. A password reset goes through the password broker, which checks the token, calls back only for the person the email and token belong to, and deletes the token afterwards:

```php
<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Data\ResetUserPasswordData;
use App\Exceptions\UserValidationException;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

class ResetUserPasswordAction
{
    public function __construct(
        private readonly EndUserSessionsAction $endUserSessionsAction,
    ) {}

    public function __invoke(ResetUserPasswordData $data): User
    {
        $reset = null;

        Password::broker()->reset(
            ['email' => $data->email, 'token' => $data->token, 'password' => $data->password],
            function (User $user) use ($data, &$reset): void {
                DB::transaction(function () use ($user, $data): void {
                    $user->update(['password' => $data->password]);

                    ($this->endUserSessionsAction)($user);
                });

                event(new PasswordReset($user));

                $reset = $user;
            },
        );

        return $reset ?? throw UserValidationException::cannotResetPasswordWithInvalidLink();
    }
}
```

A wrong token and an email no one uses both leave `$reset` null and throw the same field error, so the reset form doesn't tell who has an account. The controller that calls it is in [fortify.md](fortify.md).

A social provider's claim of an unverified account calls it too ([social-sign-in.md](social-sign-in.md)).

## Recording the version at sign-in

```php
<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;

class RecordSessionVersion
{
    /**
     * The version comes from the very model that passed the credential check, so a sign-in in flight as the version
     * moves on records the old one and is signed out at its next request.
     */
    public function handle(Login $event): void
    {
        if ($event->user instanceof User) {
            session()->put(User::SESSION_VERSION_KEY, $event->user->session_version);
        }
    }
}
```

Discovered from `app/Listeners` like any other listener, and not queued: it writes the session of the request that signed in. `SessionGuard` fires `Login` from `login()` (Fortify's password sign-in, and `Auth::login()` after sign-up or a provider callback) and when a remember cookie signs someone in, so every way in records a version. Regenerating the session after sign-in keeps its data.

## Signing out a stale session

```php
<?php

declare(strict_types=1);

namespace App\Http\Web\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * A session remembers the session version its person had as they signed in; once the person's version moves on, the
 * session is signed out. A session holding no version never passed through sign-in, and is signed out too.
 */
class EnsureSessionIsCurrent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $request->hasSession()) {
            $this->signOutIfStale($request, $user);
        }

        /** @var Response */
        return $next($request);
    }

    private function signOutIfStale(Request $request, User $user): void
    {
        $session = $request->session();

        if ($session->get(User::SESSION_VERSION_KEY) !== $user->session_version) {
            Auth::guard('web')->logoutCurrentDevice();
            $session->invalidate();
            $session->regenerateToken();

            throw new AuthenticationException(redirectTo: route('login'));
        }
    }
}
```

- **`$request->user()` resolves a remember cookie first.** That sign-in fires `Login`, the listener records the current version, and the check passes. This is why the remember token has to rotate with the version.
- **`logoutCurrentDevice()`, not `logout()`.** Both clear this session and queue the recaller cookie's removal; `logout()` also cycles the user's remember token, which would sign the rightful owner out of every other device whenever a stale session turned up.
- **`AuthenticationException`** lets the exception handler answer as it does for any guest: a redirect for a page request, a 401 for JSON.

Appended to the `web` group in the middleware booter ([laravel-providers](../../laravel-providers/SKILL.md)), so it runs after `StartSession` on every web request:

```php
<?php

declare(strict_types=1);

namespace App\Booters;

use App\Http\Web\Middleware\EnsureSessionIsCurrent;
use Illuminate\Foundation\Configuration\Middleware;

class MiddlewareBooter
{
    public function __invoke(Middleware $middleware): void
    {
        $middleware->web(append: [
            EnsureSessionIsCurrent::class,
        ]);
    }
}
```

## Tests

Helpers in `tests/Pest.php`:

```php
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as LaravelTestCase;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\flushSession;

/**
 * Signs a person in as signing in through the app would, with the session version the session must hold.
 */
function signIn(User $user): LaravelTestCase
{
    return actingAs($user)->withSession([User::SESSION_VERSION_KEY => $user->session_version]);
}

/**
 * A test's requests share one app, which keeps the person it signed in; a browser's next request finds them afresh
 * through its session.
 */
function asTheNextRequest(): void
{
    Auth::forgetGuards();
}

function inANewBrowser(): void
{
    flushSession();
    asTheNextRequest();
}
```

`resetTokenSentTo($user)` and `verificationLinkSentTo($user)` read the token and the link out of `Notification::assertSentTo()`'s callback, so a test walks the same path a person does.

The middleware:

```php
test('cannot stay signed in from a session that holds no session version', function (): void {
    actingAs(User::factory()->create())
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});

test('can stay signed in from a session that holds the current session version', function (): void {
    signIn(User::factory()->create())
        ->get('/')
        ->assertOk();
});
```

The takeover the version exists to stop, end to end:

```php
test('cannot stay signed in from a sign-up made with the email before its owner reset the password', function (): void {
    Notification::fake();
    post('/register', ['name' => 'Mallory', 'email' => 'ada@example.com', 'password' => 'mallorys-password']);
    $squattersSession = session()->all();
    $user = User::query()->sole();

    inANewBrowser();
    post('/forgot-password', ['email' => 'ada@example.com']);
    post('/reset-password', ['token' => resetTokenSentTo($user), 'email' => 'ada@example.com', 'password' => 'adas-own-password']);
    post('/login', ['email' => 'ada@example.com', 'password' => 'adas-own-password']);
    get(verificationLinkSentTo($user));
    asTheNextRequest();
    get('/')->assertOk();

    inANewBrowser();
    withSession($squattersSession)
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});

test('cannot be signed in by a remember-me cookie set before the password was reset', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    $cookie = post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => 'on'])
        ->getCookie(Auth::guard()->getRecallerName());

    inANewBrowser();
    post('/forgot-password', ['email' => $user->email]);
    post('/reset-password', ['token' => resetTokenSentTo($user), 'email' => $user->email, 'password' => 'a-new-password']);

    inANewBrowser();
    withCookie($cookie->getName(), (string) $cookie->getValue())
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});
```

The action's unit tests: it moves the version on, gives a new remember token, and leaves everyone else's version alone.
