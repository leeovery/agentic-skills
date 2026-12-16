# The session version

What an app with web sessions adds so that a change of trust ends every session opened before it, on any session driver. `EndUserSessionsAction` and the `Login` listener are in [SKILL.md](../SKILL.md)'s example.

## The column

```php
$table->string('password')->nullable();
$table->rememberToken();
$table->unsignedInteger('session_version')->default(1);
```

`password` is nullable once social sign-in exists: a person made by a provider has none, and a claim clears one.

## The model

```php
#[Hidden(['password', 'remember_token', 'session_version'])]
class User extends Authenticatable implements MustVerifyEmail
{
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
            // ...
            'session_version' => 'integer',
        ];
    }
}
```

- **The key sits on the model beside the version**, so the listener, the middleware and the test helper all read one constant.
- **`$attributes` gives a new person the version.** Sign-up signs in the model it just inserted, which never read the column's default, so without it the listener records null and the person's next request signs them out.
- **The `integer` cast** keeps the middleware's strict comparison true whatever type the database driver hands back.

## Signing out a stale session

```php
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

`logoutCurrentDevice()`, not `logout()`: `logout()` also cycles the remember token, which would sign the rightful owner out of every other device whenever a stale session turned up.

It's appended to the `web` group in the middleware booter ([laravel-providers](../../laravel-providers/SKILL.md)), so it runs after `StartSession` on every web request:

```php
$middleware->web(append: [
    EnsureSessionIsCurrent::class,
]);
```

## Tests

`actingAs()` fires no `Login`, so the middleware signs it out. Tests sign in through a helper in `tests/Pest.php` that seeds the version too:

```php
function signIn(User $user): LaravelTestCase
{
    return actingAs($user)->withSession([User::SESSION_VERSION_KEY => $user->session_version]);
}
```

With one test that `actingAs()` alone is signed out:

```php
test('cannot stay signed in from a session that holds no session version', function (): void {
    actingAs(User::factory()->create())
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});
```

The takeover the version exists to stop, end to end. A test's requests share one app whose guard keeps its user, so `Auth::forgetGuards()` stands between the browsers:

```php
test('cannot stay signed in from a sign-up made with the email before its owner reset the password', function (): void {
    Notification::fake();
    post('/register', ['name' => 'Mallory', 'email' => 'ada@example.com', 'password' => 'mallorys-password']);
    $squattersSession = session()->all();
    $user = User::query()->sole();

    flushSession();
    Auth::forgetGuards();
    post('/reset-password', [
        'token' => Password::broker()->createToken($user),
        'email' => 'ada@example.com',
        'password' => 'adas-own-password',
    ]);

    flushSession();
    Auth::forgetGuards();
    withSession($squattersSession)
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});
```

A remember cookie set before the reset gets the same test, replayed with `withCookie()`.
