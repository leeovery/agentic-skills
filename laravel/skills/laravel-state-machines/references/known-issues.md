# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `handle()` must return the model

- **Seen:** spatie/laravel-model-states 2.x, version not recorded, 2026-10-13
- **What happens:** the package builds the transition with the model first, calls `handle()`, and reads the state off the model it returns. A `handle()` that returns the state breaks the transition.
- **Affects:** "A transition takes the model in its constructor"
- **Fixed when:** the package no longer reads the result of `handle()`

## `transitionTo()` is typed as `Model`

- **Seen:** spatie/laravel-model-states 2.x, version not recorded, 2026-10-13
- **What happens:** `transitionTo()` declares a `Model` return, so `updateTo{State}()` returns `self|Model`. It is the one union return a model has, an exception to laravel-models' rule against them.
- **Affects:** "The model is the only caller of `transitionTo()`"
- **Fixed when:** `transitionTo()` returns `static` or a generic the analyser resolves to the model, and the helper can return `self`

## A transition's extra arguments must be optional

- **Seen:** spatie/laravel-model-states 2.x, version not recorded, 2026-10-13
- **What happens:** `canTransitionTo()` builds the transition class with only the arguments it's given, so a required constructor argument beyond the model makes the guard throw.
- **Affects:** "A transition needs data from the caller", and "Guards live in the action"
- **Fixed when:** `canTransitionTo()` checks the graph without building the transition
