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
    'views' => true,
    'features' => [
        Features::emailVerification(),
    ],
];
```

- **`registration` and `resetPasswords` are absent.** Their routes are the app's. Left on, Fortify would register its own routes on the same URLs and call contracts the app doesn't bind. `Features::twoFactorAuthentication()` joins the list when the app turns two-factor on.
- **`views` is true** behind an Inertia front end: it's what makes Fortify register its `GET` page routes. The false setting is for a front end that owns its routing, such as a separate SPA.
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

| Route | Name | Does |
|---|---|---|
| `GET /register` | `register` | the sign-up page |
| `POST /register` | `register.store` | creates the person, signs them in |
| `GET /forgot-password` | `password.request` | the reset-link page |
| `POST /forgot-password` | `password.email` | sends the link, one answer |
| `GET /reset-password/{token}` | `password.reset` | the reset page, with `token` and `email` |
| `POST /reset-password` | `password.update` | resets the password |

All behind `guest`. `password.reset` is the one name that must match: `ResetPassword` builds its link with `route('password.reset', ['token' => …, 'email' => …])`. The others keep Fortify's names, so the pages link to them as they would to Fortify's.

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

The transformer lowercases it, as for sign-up and reset:

```php
public static function fromRequest(SendPasswordResetLinkRequest $request): SendPasswordResetLinkData
{
    return new SendPasswordResetLinkData(
        email: Str::lower($request->string('email')->value()),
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
<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers;

use App\Actions\User\SendPasswordResetLinkAction;
use App\Data\Transformers\Web\SendPasswordResetLinkDataTransformer;
use App\Http\Controllers\Controller;
use App\Http\Web\Requests\SendPasswordResetLinkRequest;

class SendPasswordResetLinkController extends Controller
{
    public function __invoke(SendPasswordResetLinkRequest $request, SendPasswordResetLinkAction $sendPasswordResetLinkAction)
    {
        $sendPasswordResetLinkAction(SendPasswordResetLinkDataTransformer::fromRequest($request));

        return back()->with('status', __('passwords.sent'));
    }
}
```

- **The broker decides and the answer doesn't change.** `sendResetLink()` finds no one for an unknown address, and sends nothing for an address that had a link within `auth.passwords.users.throttle` seconds; both come back as the same redirect and status as a sent link.
- **The Timebox still pads it.** `sendResetLink()` runs inside a `Timebox` of `auth.timebox_duration` microseconds (200,000 by default): a fast answer is padded to that, a slower one isn't. With the notification queued, the work for a real address is a token insert and a queue push, well inside the box.
- **`lang/en/passwords.php` words `sent` so it's true either way**: "If an account uses that email, we've sent a link to reset its password."

## The password reset

`ResetUserPasswordAction` calls `Password::broker()->reset()`, updates the password and calls `EndUserSessionsAction` inside its callback, and returns the broker's status ([session-version.md](session-version.md)). Its form request holds `token`, `email` and `password` with `Password::defaults()`, and its transformer lowercases the email. The controller turns the status into the answer:

```php
$status = $resetUserPasswordAction(ResetUserPasswordDataTransformer::fromRequest($request));

return $status === Password::PASSWORD_RESET
    ? to_route('login')->with('status', __($status))
    : back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
```

`passwords.user` (no one has that address) is worded the same as `passwords.token` ("This link to reset your password has expired or has already been used. Ask for a new one."), so the reset form doesn't say who has an account either.

## Sign-up

The same shape: `CreateUserRequest` (with `Rule::unique(User::class)` and `Password::defaults()`), a transformer that lowercases the email, and `CreateUserAction`, which creates the person and dispatches `Registered`; Laravel listens for it with `SendEmailVerificationNotification`. The controller signs them in with `Auth::login($user)`, which fires `Login` and records the session version, regenerates the session, and redirects.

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

test('can see the confirm-password page', function (): void {
    signIn(User::factory()->create())
        ->get('/user/confirm-password')
        ->assertOk();
});
```

Every page route, Fortify's and the app's, gets a test that it renders; for Fortify's, that's what catches a missing view binding.
