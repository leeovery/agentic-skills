# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## A stock password reset leaves old sessions signed in

- **Seen:** laravel/fortify 1.45.0, laravel/framework 13.47.0, the React starter kit on main, 2026-12-16
- **What happens:** Fortify's `CompletePasswordReset` and the starter kits' reset controllers set the new password and rotate the remember token, and nothing else. A session opened before the reset, such as one from a sign-up made with someone else's address, stays signed in after the owner resets the password.
- **Affects:** a password reset ends every session through `EndUserSessionsAction`.
- **Fixed when:** a session captured before a stock reset is signed out at its next request. The session version stays for the social claim either way.

## `AuthenticateSession` skips a user with no password

- **Seen:** laravel/framework 13.47.0, 2026-12-16
- **What happens:** `AuthenticateSession::handle()` returns early for a user with no password hash, so it never covers a social-only account, and a claim leaves the claimed account with no password.
- **Affects:** the session version, in place of `AuthenticateSession`.
- **Fixed when:** `AuthenticateSession` signs out a passwordless user's stale session.

## Nothing limits sign-up or the reset

- **Seen:** laravel/fortify 1.45.0, 2026-12-16
- **What happens:** Fortify throttles sign-in and two-factor only. Its sign-up, reset-link and reset routes carry no limiter, and a bare app has none either.
- **Affects:** sign-up, the reset-link request and the reset are rate limited.
- **Fixed when:** Fortify's routes for these flows carry a limiter. The app's own routes keep theirs either way.

## The reset-link Timebox

- **Seen:** laravel/framework 13.47.0, 2026-12-16
- **What happens:** `PasswordBroker::sendResetLink()` runs inside a `Timebox` of `auth.timebox_duration` microseconds, 200,000 by default. A faster answer is padded to it, a slower one isn't, so an inline mail send over 200ms makes a real address slower to answer than an unknown one. The broker's own throttle, `auth.passwords.users.throttle`, sends nothing for an address that had a link within it, and answers like a sent link.
- **Affects:** reset and verification mail is queued.
- **Fixed when:** the broker answers in a fixed time whatever the send takes. Queued mail stays, so no sign-up waits on the mail transport.

## Socialite has no common verified flag

- **Seen:** laravel/socialite 5.33.0, 2026-12-16
- **What happens:** Socialite's user has no email-verified accessor. Google puts `email_verified` in the raw payload; other providers differ (GitHub's provider already picks the primary verified address), so the transformer reads the one the provider documents.
- **Affects:** finding the person by an email the provider has verified.
- **Fixed when:** Socialite's user contract has a verified accessor. Then the transformer reads it.

## The page routes Fortify registers

- **Seen:** laravel/fortify 1.45.0, 2026-12-16
- **What happens:** with `views` on, Fortify registers a `GET` page route per feature, each answering from a view bound in the provider. A route whose view isn't bound throws `BindingResolutionException` and answers 500. With `registration` and `resetPasswords` off:

  | Page route | Registered when | Binding |
  |---|---|---|
  | `/login` | always | `loginView()` |
  | `/user/confirm-password` | always, whatever the features | `confirmPasswordView()` |
  | `/email/verify` | `emailVerification` is on | `verifyEmailView()` |
  | `/two-factor-challenge` | `twoFactorAuthentication` is on | `twoFactorChallengeView()` |

- **Affects:** which of the kit's view bindings stay, and the render test for every page route.
- **Fixed when:** `php artisan route:list` lists a different set of Fortify page routes. Then update the table.
