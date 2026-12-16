# Fortify, and the flows the app runs itself

Fortify runs the flows it can run whole: sign-in with its throttle, sign-out, email verification, password confirmation and two-factor. The app runs sign-up, the reset-link request and the password reset as its own controllers calling its own actions.

## What changes from the starter kit

Start from the React starter kit's Fortify setup, then:

- **`Features::registration()` and `Features::resetPasswords()` come out of `config/fortify.php`.** Their routes are the app's. Left on, Fortify registers its own on the same URLs and calls contracts the app doesn't bind.
- **The kit's `CreateNewUser` and `ResetUserPassword`, and `configureActions()` that binds them, go.** Nothing calls them.
- **The `registerView()`, `requestPasswordResetLinkView()` and `resetPasswordView()` bindings go.** Those pages come from the app's own routes now.
- **The login view's `canResetPassword` prop reads `Features::resetPasswords()`, which is now off.** Pass `true`, so the sign-in page still links to the app's reset.

## The app's own routes

```php
Route::middleware('guest')->group(function (): void {
    Route::get('/register', ShowSignUpController::class)
        ->name('register');
    Route::post('/register', CreateUserController::class)
        ->middleware(ThrottleRequests::using(RateLimiterName::SignUp))
        ->name('register.store');

    Route::get('/forgot-password', ShowForgotPasswordController::class)
        ->name('password.request');
    Route::post('/forgot-password', SendPasswordResetLinkController::class)
        ->middleware(ThrottleRequests::using(RateLimiterName::PasswordResetLink))
        ->name('password.email');
    Route::get('/reset-password/{token}', ShowResetPasswordController::class)
        ->name('password.reset');
    Route::post('/reset-password', ResetUserPasswordController::class)
        ->middleware(ThrottleRequests::using(RateLimiterName::PasswordReset))
        ->name('password.update');
});
```

The same URLs and names Fortify gave them, behind `guest` as Fortify had them.

## The rate limiters

The numbers are the project's; the keying and the answer are the house's. In `AppServiceProvider::bootRateLimiters()` ([laravel-providers](../../laravel-providers/SKILL.md)):

```php
private function bootRateLimiters(): void
{
    RateLimiter::for(RateLimiterName::SignUp, fn (Request $request): Limit => $this->backToTheForm(Limit::perMinute(10)->by($request->ip())));
    RateLimiter::for(RateLimiterName::PasswordResetLink, $this->limitByAddressAndEmail(...));
    RateLimiter::for(RateLimiterName::PasswordReset, $this->limitByAddressAndEmail(...));
}

/**
 * @return list<Limit>
 */
private function limitByAddressAndEmail(Request $request): array
{
    return [
        $this->backToTheForm(Limit::perMinute(10)->by($request->ip())),
        $this->backToTheForm(Limit::perMinute(5)->by($request->string('email', strict: true)->lower().'|'.$request->ip())),
    ];
}

private function backToTheForm(Limit $limit): Limit
{
    return $limit->response(fn (Request $request, array $headers): RedirectResponse => back()
        ->withInput($request->except('password'))
        ->withErrors(['email' => __('auth.throttle', ['seconds' => $headers['Retry-After']])]));
}
```

- **Per IP on all three, per email plus IP on the two that name an account.** The per-IP limit stops one client spraying addresses; the per-email limit stops one client hammering one address, while a request for another email still goes through.
- **`auth.throttle` is the line Fortify's sign-in throttle shows**, so every form reads the same.

## Sign-up

The form request checks the lower-cased email is free, beside the other rules, so every error shows at once:

```php
'email' => [
    'required',
    'string',
    'max:255',
    'email',
    'bail',
    function (string $attribute, mixed $value, Closure $fail): void {
        if (User::query()->where('email', Str::lower($value))->exists()) {
            $fail(__('auth.taken'));
        }
    },
],
```

A closure rather than `Rule::unique()`: every stored email is lower-cased, Postgres compares case, and the request may not rewrite its input ([laravel-validation](../../laravel-validation/SKILL.md)). The action makes the database's unique index the final check:

```php
try {
    $user = User::query()->withSavepointIfNeeded(fn (): User => User::query()->create([
        'name' => $data->name,
        'email' => $data->email,
        'password' => $data->password,
    ]));
} catch (UniqueConstraintViolationException) {
    throw UserValidationException::cannotSignUpWithTakenEmail();
}

event(new Registered($user));
```

The controller then signs the person in with `Auth::login()`, which records the session version. Both of the app's auth field errors are factories on one `ValidationException` subclass ([laravel-exceptions](../../laravel-exceptions/SKILL.md)):

```php
public static function cannotSignUpWithTakenEmail(): static
{
    return static::withMessages([
        'email' => __('auth.taken'),
    ]);
}
```

## The reset-link request

The form request validates the address's shape only, never `exists:users`. The action hands it to the broker and returns nothing:

```php
/**
 * The broker sends nothing for an email no one uses, or one sent a link within its throttle, and says so; nothing is
 * returned, so no caller can answer differently for them.
 */
class SendPasswordResetLinkAction
{
    public function __invoke(SendPasswordResetLinkData $data): void
    {
        Password::broker()->sendResetLink(['email' => $data->email]);
    }
}
```

The controller answers `back()->with('status', __('passwords.sent'))` every time.

## The password reset

The action resets through the broker, and the broker calls back only for the person the email and token belong to:

```php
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
```

A wrong token and an unknown email both leave `$reset` null and throw the same field error, which reads as an expired link. The controller redirects to sign-in with `passwords.reset`.

## Queued mail

```php
class ResetPasswordNotification extends ResetPassword implements ShouldQueue
{
    use Queueable;
}
```

`VerifyEmailNotification` extends `VerifyEmail` the same way. The user sends them:

```php
public function sendEmailVerificationNotification(): void
{
    $this->notify(new VerifyEmailNotification);
}

/**
 * @param  string  $token
 */
public function sendPasswordResetNotification(#[SensitiveParameter] $token): void
{
    $this->notify(new ResetPasswordNotification($token));
}
```

## Tests

Every page route, Fortify's and the app's, gets a test that it renders; for Fortify's, that's what catches a missing view binding. The enumeration tests assert the same answer for a known and an unknown address:

```php
test('can ask for a reset link for an unknown email, and hear the same answer', function (): void {
    Notification::fake();

    from('/forgot-password')
        ->post('/forgot-password', ['email' => 'nobody@example.com'])
        ->assertRedirect('/forgot-password')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', "If an account uses that email, we've sent a link to reset its password.");

    Notification::assertNothingSent();
});
```
