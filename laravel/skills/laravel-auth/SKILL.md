---
name: laravel-auth
description: Web sign-in that ends every session when trust changes and tells no one who has an account, with social sign-in through Socialite, sign-up and password reset in the app's own controllers, and Fortify for the rest. Use when building or changing sign-in, sign-up, password reset, email verification, social sign-in, Fortify's setup or session handling.
---

# Laravel Auth

A web session keeps trusting whoever signed in until something ends it, and the stock flows end less than they seem to. Each person therefore carries a session version: a change of trust moves it on, and every session holding an older one is signed out at its next request, whatever stores the sessions. Sign-in also gives strangers no way to learn who has an account. Every flow that writes a person's data, social sign-in, sign-up and password reset, is the app's own controller calling its own action; Fortify keeps the flows it runs whole. The pages a person sees belong to [laravel-inertia](../laravel-inertia/SKILL.md).

## Rules

- **Every person has a session version.** An unsigned integer `session_version` column on `users`, default 1, hidden from serialisation. One action, `EndUserSessionsAction`, increments it and rotates the remember token in a single write. Nothing has to find and delete sessions, so it works on any session driver. The token rotates with the version because a remember cookie signs in afresh and records the current version: moving the version alone lets an old cookie straight back in.
- **A password reset ends every session, and so does a social provider's claim of an account.** Both call `EndUserSessionsAction`, so someone who registered another person's address loses their session once the owner resets the password or the provider proves the address. Never rely on the stock reset to do it.
- **The session records the version at sign-in, from the model that passed the check.** A `Login` listener puts `$event->user->session_version` into the session, so every way in records one. Never re-read the user there: a sign-in whose check passed just before a claim would record the new version and survive the claim. The listener runs synchronously, unlike the queued listeners [laravel-jobs](../laravel-jobs/SKILL.md) describes, because it writes the current request's session.
- **Middleware on the `web` group signs out a stale or missing version.** It compares the session's version with the user's strictly. A session holding none never passed through sign-in, so it's signed out too. Sign out with `logoutCurrentDevice()`, invalidate the session and throw `AuthenticationException` toward the login route. `logout()` would cycle the remember token and sign the rightful owner out of their other devices as well.
- **Forgot-password gives one answer whether or not the account exists.** An unknown address and one the broker sent a link to within its throttle get the same redirect and the same status as a sent link, never a validation error, so its form request has no `exists:users` rule. Word the status so it's true either way: "If an account uses that email, we've sent a link to reset its password." Any other answer lets anyone test which addresses have accounts. The reset gives one field error for a wrong token and an unknown address alike, so a wrong address reads as an expired link.
- **Sign-up says an email is taken, and the database has the last word.** The form request checks the lower-cased email is free, so a taken email shows beside every other error. Two sign-ups can both pass that check, so the action inserts inside `withSavepointIfNeeded()` and turns `UniqueConstraintViolationException` into the same error on `email`, through a `UserValidationException` factory ([laravel-exceptions](../laravel-exceptions/SKILL.md)). Without the catch, the second sign-up's insert is a 500.
- **Sign-up, the reset-link request and the reset are rate limited.** All three are limited per IP; the reset-link request and the reset also per email plus IP, the email lower-cased and keyed as given whether or not an account uses it, so being throttled tells no one who has an account. Each limiter is a `RateLimiterName` case, registered and routed as [laravel-providers](../laravel-providers/SKILL.md) says.
- **A throttled form goes back with an error on `email`**, as Fortify's sign-in throttle does. Each `Limit` takes a `response()` callback that redirects back with the input, less the password, and `auth.throttle` with the `Retry-After` seconds. A bare 429 shows Laravel's raw error page in Inertia's error dialog.
- **Reset and verification mail is queued.** The user's `sendPasswordResetNotification()` and `sendEmailVerificationNotification()` send subclasses of `ResetPassword` and `VerifyEmail` that implement `ShouldQueue`. Sent inline, the mail makes a real address measurably slower to answer than an unknown one, and holds every sign-up on the mail transport.

Read [session-version.md](references/session-version.md) when adding the session version to an app: the column, the model, the middleware and its wiring, the sign-in helper for tests and a takeover test.

### When the app signs in through a social provider

- **Find the person by provider id, then by an email the provider has verified.** The provider id lives in a unique column (`google_id`). The transformer reads the provider's own verified flag, and the action refuses an account whose email the provider hasn't verified. An unverified address proves nothing; linking on it hands the account to whoever typed it.
- **Claiming an account whose email was never verified clears its password and ends its sessions.** Mark it verified, set `password` to null and call `EndUserSessionsAction`, in one transaction. The provider has proved the address, so whoever registered it unverified loses the password they chose and every session they hold. A verified account links and keeps both.
- **Refuse, rather than relink, an account that already has a different provider id.** Relinking would let a second provider account with the same address take over the first one's account. The refusal is a domain exception the person can read.
- **Linking by email trusts every stored email.** It's safe only while each one is verified, or is an unverified claim the provider's owner wins. An email change therefore verifies the new address before storing it.
- **A callback the session no longer expects returns quietly.** `InvalidStateException` (the back button, an expired session) and `error=access_denied` (cancelled at the provider) redirect to sign-in with no error and nothing reported. Any other provider error or Socialite failure is a domain exception with its cause chained ([laravel-exceptions](../laravel-exceptions/SKILL.md)).

Read [social-sign-in.md](references/social-sign-in.md) when building or changing social sign-in: the column, the verified flag, the action's decision order, the callback and a takeover test.

### When the app uses Fortify

- **Fortify keeps the flows it runs whole: sign-in with its throttle, sign-out, email verification, confirm-password and two-factor.** Sign-up, the reset-link request and the password reset are the app's own invokable controllers (form request, transformer, action, redirect) on routes that render the app's pages, and Fortify's `registration` and `resetPasswords` features are off. Fortify hands those two flows to `CreatesNewUsers::create(array $input)` and `ResetsUserPasswords::reset($user, array $input)` with raw arrays, so reaching the app's actions through them takes adapter classes that duplicate the actions and sit in a folder where nothing like them belongs.
- **The app's flows go through the password broker.** The reset-link action calls `Password::broker()->sendResetLink()` and returns nothing, so its controller can only give the one answer. The reset action calls `Password::broker()->reset()`, whose callback updates the password and calls `EndUserSessionsAction` in one transaction; it returns the person, or throws the one field error when the broker never called back. The broker owns the tokens, their expiry and the throttle; the app owns only what happens to the person.
- **The app's routes keep Fortify's URLs and names.** `register`, `password.request`, `password.email`, `password.reset` and `password.update`, as [laravel-routing](../laravel-routing/SKILL.md) keeps any name a package fixes, so nothing that links to them changes.
- **The app's transformers lowercase the email.** `lowercase_usernames` lowercases only on routes Fortify runs. Sign-up and reset are the app's, so `Str::lower()` in their transformers keeps each stored address matching what Fortify's sign-in looks up.

Read [fortify.md](references/fortify.md) when wiring Fortify or building sign-up and password reset: what changes from the starter kit's setup, the routes and their limiters, the actions and the queued notifications.

Read [references/known-issues.md](references/known-issues.md) when a reset, a limiter, a Fortify page route or a provider's verified flag misbehaves.

## Example

The two pieces every change of trust and every sign-in pass through:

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

```php
<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;

class RecordSessionVersion
{
    public function handle(Login $event): void
    {
        if ($event->user instanceof User) {
            session()->put(User::SESSION_VERSION_KEY, $event->user->session_version);
        }
    }
}
```

`ResetUserPasswordAction` updates the password and calls `EndUserSessionsAction` in one transaction; the social action calls it when it claims an account. `EnsureSessionIsCurrent`, appended to the `web` group, does the rest.

## Reach for these when the situation calls for it

**The provider callback is public and calls out to the provider.** Throttle it per IP with its own `RateLimiterName` case, like the forms' limiters. It's a redirect from the provider, not a form, so it needs no `response()` callback.

## Testing

- **`actingAs()` fires no `Login` event, so the middleware signs it out.** Sign in through a helper in `tests/Pest.php` that also seeds the version, `actingAs($user)->withSession([User::SESSION_VERSION_KEY => $user->session_version])`, and keep one test proving `actingAs()` alone is redirected to `/login`.
- **Reproduce each takeover end to end.** Capture the squatter's session or remember cookie, let the owner reset or claim, then replay it and assert it's signed out.
- **Throttle tests assert the form's `email` error and no password in the flashed input, never a 429.** The per-email limit runs for a known and an unknown address alike.
- **Enumeration tests assert the same answer.** An unknown address and a second request within the throttle get the sent link's status, `assertSessionHasNoErrors()`, and `Notification::assertNothingSent()` or `assertSentToTimes(..., 1)`.

Style and helpers follow [laravel-testing](../laravel-testing/SKILL.md).

## Anti-patterns

- ❌ Relying on a password reset, or on `AuthenticateSession`, to end the sessions opened before it.
- ❌ Re-reading the user in the `Login` listener: `User::find($event->user->id)->session_version`.
- ❌ Treating a session with no version as current.
- ❌ `Auth::logout()` in the session-version middleware.
- ❌ Moving the session version without rotating the remember token.
- ❌ A forgot-password page that says "We can't find a user with that email address."
- ❌ Reset or verification mail sent inline during the request.
- ❌ Linking a social account by an email the provider hasn't verified, or overwriting an account's existing provider id.
- ❌ A stale-state callback that shows an error page or reports an exception.
- ❌ A class adapting `CreatesNewUsers` or `ResetsUserPasswords` to an action, or Fortify's `registration` or `resetPasswords` feature left on beside the app's own flows.
- ❌ A reset-link action that returns the broker's status, or a controller that answers differently by it.
- ❌ A taken email checked only in the form request, or only in the action.
- ❌ Sign-up or reset routes with no limiter, a limit keyed only on accounts that exist, or a throttled form answered with a bare 429.
- ❌ `->middleware('throttle:sign-up')`, a limiter named by a string.
- ❌ `exists:users` on the forgot-password form's email.

## Related

- [laravel-inertia](../laravel-inertia/SKILL.md) — the sign-in pages and how they render
- [laravel-actions](../laravel-actions/SKILL.md) — the actions the sign-up, reset and provider callback controllers call
- [laravel-dtos](../laravel-dtos/SKILL.md) — the DTOs and transformers between request and action
- [laravel-validation](../laravel-validation/SKILL.md) — the form requests the app's auth controllers validate with
- [laravel-controllers](../laravel-controllers/SKILL.md) — the sign-up, reset and provider controllers
- [laravel-exceptions](../laravel-exceptions/SKILL.md) — the social sign-in failures, and `UserValidationException`
- [laravel-jobs](../laravel-jobs/SKILL.md) — listeners, and why this one isn't queued
- [laravel-providers](../laravel-providers/SKILL.md) — the middleware booter, and where rate limiters are registered
- [laravel-policies](../laravel-policies/SKILL.md) — what a signed-in user may do, once signed in
- [laravel-testing](../laravel-testing/SKILL.md) — testing style
