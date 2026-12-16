# Fortify, and the flows the app runs itself

Fortify runs the flows it can run whole: sign-in with its throttle, sign-out, email verification, password confirmation and two-factor. The app runs the flows that write a person's data, sign-up, the reset-link request and the password reset, as its own controllers calling its own actions. Nothing adapts Fortify's array-taking contracts to an action, because nothing calls them.

## Config

```php
<?php

declare(strict_types=1);

use Laravel\Fortify\Features;

// config/fortify.php, the keys that differ from the published file
return [
    'home' => '/',
    'lowercase_usernames' => true,
    'features' => [
        Features::emailVerification(),
    ],
];
```

- **`registration` and `resetPasswords` are absent.** Their routes are the app's. Left on, Fortify would register its own routes on the same URLs and call contracts the app doesn't bind. `Features::twoFactorAuthentication()` joins the list when the app turns two-factor on.
- **`views` stays at its default, true,** behind an Inertia front end: it's what makes Fortify register its `GET` page routes. The false setting is for a front end that owns its routing, such as a separate SPA.
- **`lowercase_usernames`** applies only on routes Fortify runs, here sign-in. The app's sign-up and reset transformers lowercase the email themselves.

## The provider

```php
<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->bootViews();
    }

    private function bootViews(): void
    {
        Fortify::loginView(fn (Request $request): Response => Inertia::render('auth/login', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request): Response => Inertia::render('auth/verify-email', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::confirmPasswordView(fn (): Response => Inertia::render('auth/confirm-password'));
    }
}
```

Registered in `bootstrap/providers.php`. Each `…View()` call binds a view-response contract, and Fortify's `SimpleViewResponse` calls the closure with the request and turns the Inertia response into the page. One binding per page route Fortify registers, no more:

| Fortify page route | Registered when | Binding |
|---|---|---|
| `/login` | always, with `views` on | `loginView()` |
| `/user/confirm-password` | always, with `views` on | `confirmPasswordView()` |
| `/email/verify` | `emailVerification` is on | `verifyEmailView()` |
| `/two-factor-challenge` | `twoFactorAuthentication` is on | `twoFactorChallengeView()` |

A route whose binding is missing throws a `BindingResolutionException` and answers 500. The login page shows `status` because a completed reset redirects there with one. What the pages hold belongs to [laravel-inertia](../../laravel-inertia/SKILL.md).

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

The same URLs and names Fortify gave them, behind `guest` as Fortify had them. `password.reset` is the one name that must match: `ResetPassword` builds its link with `route('password.reset', ['token' => …, 'email' => …])`. The `Show…Controller`s each return an Inertia page; the reset page reads its email with `$request->string('email', strict: true)->value()`, because the query string comes from outside and an array there would otherwise reach the page as an array prop.

## The rate limiters

```php
<?php

declare(strict_types=1);

namespace App\Enums;

enum RateLimiterName: string
{
    case GoogleSignIn = 'google-sign-in';
    case SignUp = 'sign-up';
    case PasswordResetLink = 'password-reset-link';
    case PasswordReset = 'password-reset';
}
```

In `AppServiceProvider::bootRateLimiters()` ([laravel-providers](../../laravel-providers/SKILL.md)):

```php
/**
 * The limits on an email are keyed by the email as given, whether or not an account uses it, so being throttled
 * tells no one who has an account.
 */
private function bootRateLimiters(): void
{
    RateLimiter::for(RateLimiterName::GoogleSignIn, fn (Request $request): Limit => Limit::perMinute(30)->by($request->ip()));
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

/**
 * A form's throttle answers as sign-in's does, with an error on the email the form shows.
 */
private function backToTheForm(Limit $limit): Limit
{
    return $limit->response(fn (Request $request, array $headers): RedirectResponse => back()
        ->withInput($request->except('password'))
        ->withErrors(['email' => __('auth.throttle', ['seconds' => $headers['Retry-After']])]));
}
```

- **Per IP on all three, per email plus IP on the two that name an account.** The per-IP limit stops one client spraying addresses; the per-email limit stops one client hammering one address, while a request for another email still goes through.
- **The email key is lower-cased and taken as given.** It never asks whether an account uses the address, so a known and an unknown email are throttled alike.
- **`response()` replaces the bare 429.** `ThrottleRequests` hands the callback the request and the headers it would have sent, `Retry-After` among them. The redirect carries the input back without the password, and `auth.throttle` ("Too many attempts. Try again in :seconds seconds.") is the line Fortify's sign-in throttle shows, so every form reads the same.
- **`ThrottleRequests::using()` takes the enum case.** The provider callback's limiter has no `response()`: it's a redirect from the provider, not a form.

## Sign-up

The form request checks the lower-cased email is free, beside the other rules, so every error shows at once:

```php
public function rules(): array
{
    return [
        'name' => [
            'required',
            'string',
            'max:255',
        ],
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
        'password' => [
            'required',
            'string',
            Password::defaults(),
        ],
    ];
}
```

A closure rather than `Rule::unique()`, because every stored email is lower-cased and Postgres compares case. The action makes the database's unique index the final check:

```php
<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Data\CreateUserData;
use App\Exceptions\UserValidationException;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\UniqueConstraintViolationException;

class CreateUserAction
{
    public function __invoke(CreateUserData $data): User
    {
        $user = $this->create($data);

        event(new Registered($user));

        return $user;
    }

    /**
     * Two sign-ups racing for one email can both pass the form request's check; the unique index refuses the second.
     */
    private function create(CreateUserData $data): User
    {
        try {
            return User::query()->withSavepointIfNeeded(fn (): User => User::query()->create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => $data->password,
            ]));
        } catch (UniqueConstraintViolationException) {
            throw UserValidationException::cannotSignUpWithTakenEmail();
        }
    }
}
```

The savepoint is the same one social sign-in's racing insert uses ([social-sign-in.md](social-sign-in.md)). `Registered` is what Laravel's `SendEmailVerificationNotification` listens for, so the verification mail goes out from the queue. The controller signs the person in, which fires `Login` and records the session version:

```php
class CreateUserController extends Controller
{
    public function __invoke(CreateUserRequest $request, CreateUserAction $createUserAction)
    {
        $user = $createUserAction(CreateUserDataTransformer::fromRequest($request));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}
```

Both field errors come from one exception, a `ValidationException` subclass with a factory per failure ([laravel-exceptions](../../laravel-exceptions/SKILL.md)):

```php
<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

class UserValidationException extends ValidationException
{
    public static function cannotSignUpWithTakenEmail(): static
    {
        return static::withMessages([
            'email' => __('auth.taken'),
        ]);
    }

    /**
     * A link for an email no one uses reads as an expired one, so the reset form doesn't tell who has an account.
     */
    public static function cannotResetPasswordWithInvalidLink(): static
    {
        return static::withMessages([
            'email' => 'This link to reset your password has expired or has already been used. Ask for a new one.',
        ]);
    }
}
```

## The reset-link request

The form request validates the address's shape only, never `exists:users`:

```php
public function rules(): array
{
    return [
        'email' => [
            'required',
            'string',
            'email',
        ],
    ];
}
```

The transformer lowercases it, as sign-up's and the reset's do:

```php
public static function fromRequest(SendPasswordResetLinkRequest $request): SendPasswordResetLinkData
{
    return new SendPasswordResetLinkData(
        email: Str::lower($request->input('email')),
    );
}
```

The action hands it to the broker and returns nothing:

```php
<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Data\SendPasswordResetLinkData;
use Illuminate\Support\Facades\Password;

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

So the controller has nothing to branch on:

```php
class SendPasswordResetLinkController extends Controller
{
    public function __invoke(SendPasswordResetLinkRequest $request, SendPasswordResetLinkAction $sendPasswordResetLinkAction)
    {
        $sendPasswordResetLinkAction(SendPasswordResetLinkDataTransformer::fromRequest($request));

        return back()->with('status', __('passwords.sent'));
    }
}
```

- **The broker's throttle answers the same.** `sendResetLink()` sends nothing for an address that had a link within `auth.passwords.users.throttle` seconds; it comes back as the same redirect and status as a sent link. The route's limiter is separate, and answers known and unknown addresses alike.
- **The Timebox still pads it.** `sendResetLink()` runs inside a `Timebox` of `auth.timebox_duration` microseconds (200,000 by default): a fast answer is padded to that, a slower one isn't. With the notification queued, the work for a real address is a token insert and a queue push, well inside the box.
- **`lang/en/passwords.php` words `sent` so it's true either way**: "If an account uses that email, we've sent a link to reset its password."

## The password reset

Its form request holds `token`, `email` and `password` with `Password::defaults()`, and its transformer lowercases the email. `ResetUserPasswordAction` resets through the broker, ends the person's sessions, and throws `cannotResetPasswordWithInvalidLink()` for a wrong token and an unknown email alike ([session-version.md](session-version.md)). The controller has one answer:

```php
class ResetUserPasswordController extends Controller
{
    public function __invoke(ResetUserPasswordRequest $request, ResetUserPasswordAction $resetUserPasswordAction)
    {
        $resetUserPasswordAction(ResetUserPasswordDataTransformer::fromRequest($request));

        return to_route('login')->with('status', __('passwords.reset'));
    }
}
```

## Queued mail

```php
<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Queued so that asking for a reset link takes as long whether or not an account uses the email.
 */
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

test('cannot have a second reset link sent within a minute, and hears the same answer', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    post('/forgot-password', ['email' => $user->email]);

    from('/forgot-password')
        ->post('/forgot-password', ['email' => $user->email])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', "If an account uses that email, we've sent a link to reset its password.");

    Notification::assertSentToTimes($user, ResetPasswordNotification::class, 1);
});

test('cannot ask for a reset link for one email more than five times a minute, whether or not an account uses it', function (string $email): void {
    freezeTime();
    foreach (range(1, 5) as $attempt) {
        post('/forgot-password', ['email' => $email]);
    }

    from('/forgot-password')
        ->withHeader('X-Inertia', 'true')
        ->post('/forgot-password', ['email' => mb_strtoupper($email)])
        ->assertRedirect('/forgot-password')
        ->assertSessionHasErrors(['email' => 'Too many attempts. Try again in 60 seconds.']);
})->with([
    "an account's email" => [fn (): string => User::factory()->create()->email],
    'an unknown email' => ['nobody@example.com'],
]);

test('cannot sign up with an email already taken, and hears it beside every other error', function (): void {
    User::factory()->create(['email' => 'ada@example.com']);

    from('/register')
        ->post('/register', ['name' => 'Ada Lovelace', 'email' => 'ADA@example.com', 'password' => 'seven77'])
        ->assertRedirect('/register')
        ->assertSessionHasErrors([
            'email' => UserValidationException::cannotSignUpWithTakenEmail()->getMessage(),
            'password' => 'The password field must be at least 8 characters.',
        ]);
});

test('can see the confirm-password page', function (): void {
    signIn(User::factory()->create())
        ->get('/user/confirm-password')
        ->assertOk();
});
```

Every page route, Fortify's and the app's, gets a test that it renders; for Fortify's, that's what catches a missing view binding.

Also worth a test each: the per-IP limit on all three posts, with the password missing from the flashed input (`assertSessionMissing('_old_input.password')`); a request for another email going through while one is throttled; a reset for an unknown email hearing what a wrong token hears; and `CreateUserAction`'s unit test that an email someone already uses throws `cannotSignUpWithTakenEmail()`.
