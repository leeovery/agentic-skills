# Social sign-in

Signing people in through a provider with Socialite, Google as the example. Another provider changes the column, the driver name and where its verified flag sits; the rules stay the same.

## The column

```php
$table->string('google_id')->nullable()->unique();
```

Unique, so two people can never hold the same provider account, and a racing insert fails at the database. Hidden on the model with the other sign-in columns.

## The verified flag

The transformer lower-cases the email and reads the provider's own verified flag ([known-issues.md](known-issues.md) says why it reads the raw payload):

```php
email: Str::lower((string) $user->getEmail()),
emailVerified: $user instanceof AbstractUser && Arr::get($user->getRaw(), 'email_verified') === true,
```

Anything but an explicit `true` counts as unverified.

## The action's decision order

`FindOrCreateUserFromGoogleAction` decides in this order:

1. Refuse an email the provider hasn't verified.
2. Find the person by provider id.
3. Else find them by email, and link: refuse an account holding a different provider id; claim one whose email was never verified; then store the provider id.
4. Else create them, verified, inside `withSavepointIfNeeded()`. On `UniqueConstraintViolationException`, another callback made them first, so find them again.

The link and the claim:

```php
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

private function claim(User $user): void
{
    $user->update([
        'email_verified_at' => now(),
        'password' => null,
    ]);

    ($this->endUserSessionsAction)($user);
}
```

## The callback

The controller turns the provider's answer into a person or nothing, then signs the person in with `Auth::login()`, which records the version of the model the action returned: after a claim, the new one.

```php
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
```

No person redirects to sign-in with no error. `GoogleSignInException` is one class with a factory per failure ([laravel-exceptions](../../laravel-exceptions/SKILL.md)). A person's own failure, an unverified email or a second Google account, is a 4xx and isn't reported; a failure on the provider's side or the app's is a 5xx with its cause chained, and is. Each renders as a redirect to sign-in with its message under one error key, so the page shows it beside the provider's button. The provider's own error code goes to the report's context, never to the person.

## Tests

The claim, end to end:

```php
test('cannot stay signed in to an account Google has since claimed', function (): void {
    User::factory()->unverified()->create(['email' => 'ada@example.com']);
    post('/login', ['email' => 'ada@example.com', 'password' => 'password']);
    $squattersSession = session()->all();

    flushSession();
    Auth::forgetGuards();
    Socialite::fake('google', (new SocialiteUser)
        ->setRaw(['email_verified' => true])
        ->map(['id' => 'google-ada', 'name' => 'Ada Lovelace', 'email' => 'ada@example.com']));
    get('/auth/google/callback');

    flushSession();
    Auth::forgetGuards();
    withSession($squattersSession)
        ->get('/')
        ->assertRedirect('/login');

    assertGuest();
});
```

A sign-in whose check passed just before the claim gets the same test: fetch the user before the callback, `Auth::login()` it after, and assert the next request is signed out.
