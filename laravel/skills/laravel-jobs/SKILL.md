---
name: laravel-jobs
description: Jobs and queued listeners are thin wrappers that call one action; events carry the model they announce. Use when writing or changing a job, event, listener or queue name, or deciding whether work runs on the queue or as a reaction to an event.
---

# Laravel Jobs

Jobs, events and listeners move work off the request; none of them does the work. A job is the queue's way to call one action later. An event announces that something happened, and each listener reacts by calling one action. Queue a job when the caller knows the work must happen and only wants it off the request; dispatch an event when other parts of the app react to a change and the code that made it shouldn't know who they are.

## Rules

- **A job calls one action.** The constructor takes what the action needs, `handle()` injects the action and calls it. Nothing else: no queries, no branching, no `$order->update(...)`. The operation then runs the same whether it's queued or called directly. [laravel-actions](../laravel-actions/SKILL.md) owns the logic.
- **Named after the action it wraps.** `ExpireOrderJob` calls `ExpireOrderAction`, in `app/Jobs/`.
- **A job takes the model.** Constructor-promoted `public Order $order`. `SerializesModels` stores the id and re-fetches the row when the job runs, so the action sees current data. Never an `int $orderId` with a lookup in `handle()`, even when the row may be gone by then (see below).
- **Queue options only when the job needs them.** No `$tries`, `$timeout`, `backoff()` or `failed()` by default; the worker's settings hold until a job proves otherwise.
- **Queue names are cases of `App\Enums\Queue`.** A small enum, one case per queue a worker serves (`Default`, `Processing`). A job on a named queue sets it with the attribute below, or in its constructor, `$this->onQueue(Queue::Processing)`. Horizon's supervisors list them from the enum too: `'queue' => [Queue::Default->value, Queue::Processing->value]`.
- **Queue options are attributes wherever Laravel provides them.** `#[Queue]`, `#[UniqueFor]`, `#[Tries]`, `#[Backoff]`, `#[Timeout]` from `Illuminate\Queue\Attributes`; alias the first `as OnQueue` beside the `Queue` enum: `#[OnQueue(Queue::Processing)]`.
- **Actions dispatch jobs.** After their writes: `ExpireOrderJob::dispatch($order)`, or `dispatchIf($condition, …)`. A controller calls the action; the action decides what to queue.
- **Events are `{Subject}{PastTense}` in `app/Events/`.** `OrderPaid`, `InvoiceSent`; no `Event` suffix. An event for a state change is fired by its transition and nowhere else ([laravel-state-machines](../laravel-state-machines/SKILL.md)); where a file also imports the state, alias the event `as OrderPaidEvent`. Any other event is dispatched by the action that made the change.
- **An event carries the model, nothing derived.** `public function __construct(public Order $order) {}`. Listeners read what they need from it, so a new listener never means changing the event. Stored events in an event-sourced app are different: they carry plain values ([laravel-event-sourcing](../laravel-event-sourcing/SKILL.md)).
- **Listeners are queued and call one action.** `implements ShouldQueue`, the action constructor-injected, `handle()` passes it the event's model. A slow or failing listener then can't fail the request that fired the event. The one exception is a listener that writes the current request's session, such as [laravel-auth](../laravel-auth/SKILL.md)'s session-version listener: it runs synchronously and makes that write itself, because a queued listener has no request.
- **Listeners are named for what they do.** After the action they call, without the suffix: `SendOrderReceipt` calls `SendOrderReceiptAction`. Never `SendOrderReceiptListener`.
- **Listeners are discovered, never registered.** Laravel maps each listener in `app/Listeners` to the event its `handle()` type-hints.
- **Listeners of one event run in no set order.** Discovery takes the files in whatever order the disk gives, which can differ between a Mac and Linux, and the queue promises none either. Work that has an order is one listener, calling one action that does the steps in turn.
- **Not `final`.** Jobs, events and listeners are plain classes.

## Example

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Order\ExpireOrderAction;
use App\Enums\Queue;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ExpireOrderJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
        $this->onQueue(Queue::Processing);
    }

    public function handle(ExpireOrderAction $expireOrderAction): void
    {
        $expireOrderAction($this->order);
    }
}
```

```php
<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Actions\Order\SendOrderReceiptAction;
use App\Events\OrderPaid;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderReceipt implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly SendOrderReceiptAction $sendOrderReceiptAction,
    ) {}

    public function handle(OrderPaid $event): void
    {
        ($this->sendOrderReceiptAction)($event->order);
    }
}
```

## Reach for these when the situation calls for it

**The job's side effect mustn't repeat on redelivery.** `ShouldBeUnique` keeps a second copy off the queue; it doesn't stop a retried or redelivered job doing its work again. Key the side effect inside the action with [leeovery/laravel-idempotency](https://github.com/leeovery/laravel-idempotency).

**The job calls a rate-limited downstream.** Return `RateLimited` from `middleware()`, naming the limiter by its `RateLimiterName` case: `new RateLimited(RateLimiterName::Payments)`. The limiter is defined where [laravel-providers](../laravel-providers/SKILL.md) puts them.

**The record may be gone when the job runs.** Keep passing the model. When a missing row means the work is already done or no longer matters, as when an earlier run purged it, mark the job `#[DeleteWhenMissingModels]` so it ends quietly instead of failing.

**The action relies on context a request would set.** A job runs without the request. The acting user is an argument to the action; anything a package reads ambiently (an activity-log causer, say) goes into the job and is restored in `handle()` before the action is called. The current tenant is the exception: it travels in the payload, and the project's own queue bootstrapper enters it before each attempt and returns to central after ([laravel-multi-tenancy](../laravel-multi-tenancy/SKILL.md)).

**The frontend needs to hear about an event.** Broadcast it. `broadcastAs()` returns a stable dotted name (`order.paid`) and `broadcastWith()` sends the public id only (`['orderId' => $this->order->ulid]`), so the model's attributes never reach the socket.

**Events or jobs dispatched inside a transaction.** Make them wait for the commit with the built-ins listed in [laravel-actions](../laravel-actions/SKILL.md).

**An operation over many records.** One sweep action dispatches one job per record; see [laravel-actions](../laravel-actions/SKILL.md).

**Steps that each need their own retries, or a process whose progress matters.** Chain the jobs, one action each, or batch them when the steps can run side by side and something must happen once all are done. Between them these cover most multi-step processes. A process that waits on outside signals or long timers is a workflow instead, on the engine the project chooses.

## Testing

Run the job through the container with its action mocked; a listener the same way, via `resolve(SendOrderReceipt::class)->handle(new OrderPaid($order))`.

```php
use function Pest\Laravel\mock;

test('will expire the order', function (): void {
    $order = Order::factory()->create();

    mock(ExpireOrderAction::class)
        ->shouldReceive('__invoke')
        ->once()
        ->withArgs(fn (Order $_order): bool => $_order->is($order));

    ExpireOrderJob::dispatchSync($order);
});
```

Fakes and the rest of the test style are in [laravel-testing](../laravel-testing/SKILL.md).

## Anti-patterns

- ❌ A query, condition or write in a job's or listener's `handle()` beyond calling the action.
- ❌ `int $orderId` plus a lookup in `handle()`. Pass the model, with `#[DeleteWhenMissingModels]` when the row may be gone.
- ❌ `$tries`, `$timeout`, `backoff()` and `failed()` copied onto every job.
- ❌ `onQueue('processing')`. Use the `Queue` enum.
- ❌ A sync listener whose only work is dispatching a job. Queue the listener.
- ❌ `SendOrderReceiptListener`, or an `Event::listen()` call or `$listen` array registering it.
- ❌ A state's event dispatched outside its transition.
- ❌ `final class ExpireOrderJob`.

## Related

- [laravel-actions](../laravel-actions/SKILL.md) — the work jobs and listeners call, sweeps, and after-commit dispatch
- [laravel-state-machines](../laravel-state-machines/SKILL.md) — transitions that fire events
- [laravel-enums](../laravel-enums/SKILL.md) — enums for fixed identifiers
- [laravel-providers](../laravel-providers/SKILL.md) — where rate limiters are defined
- [laravel-testing](../laravel-testing/SKILL.md) — test style and fakes
- [laravel-event-sourcing](../laravel-event-sourcing/SKILL.md) — stored events, which carry plain values
- [leeovery/laravel-idempotency](https://github.com/leeovery/laravel-idempotency) — idempotency keys for side effects that must not repeat
