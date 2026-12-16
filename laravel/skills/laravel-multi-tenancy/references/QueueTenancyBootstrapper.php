<?php

declare(strict_types=1);

namespace App\Bootstrappers;

use Illuminate\Console\Events\CommandFinished;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Queue\Events\JobAttempted;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Queue\Events\JobRetryRequested;
use Illuminate\Queue\Jobs\SyncJob;
use Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper as BaseQueueTenancyBootstrapper;

/**
 * Every job runs in the tenant its payload names, or central when it names none, and the worker returns to central
 * once the attempt is over. The package's bootstrapper ends tenancy only on JobProcessed or JobFailed, so a job
 * released for a retry left the worker in its tenant, and the next job ran there. The payload is still the package's.
 */
class QueueTenancyBootstrapper extends BaseQueueTenancyBootstrapper
{
    private const string RETRY = 'queue:retry';

    protected static function setUpJobListener(Dispatcher $dispatcher): void
    {
        $dispatcher->listen(JobProcessing::class, function (JobProcessing $event): void {
            if (self::runsOnAWorker($event->job)) {
                self::enter($event->job->payload());
            }
        });

        // Fires in a finally: after a success, a failure and a release alike.
        $dispatcher->listen(JobAttempted::class, function (JobAttempted $event): void {
            if (self::runsOnAWorker($event->job)) {
                tenancy()->end();
            }
        });

        // queue:retry rebuilds each failed job's payload, which can unserialize the job and its models, so it does
        // that in the job's tenant. Nothing marks the end of one retry, so the command's end returns to central.
        $dispatcher->listen(JobRetryRequested::class, function (JobRetryRequested $event): void {
            self::enter($event->payload());
        });

        $dispatcher->listen(CommandFinished::class, function (CommandFinished $event): void {
            if ($event->command === self::RETRY) {
                tenancy()->end();
            }
        });
    }

    /**
     * A sync job runs inside its caller, already in the tenant its payload names. Ending tenancy after it would take
     * the caller out of its tenant and drop its open transaction, and Laravel 12's sync queue fires no JobAttempted.
     */
    private static function runsOnAWorker(object $job): bool
    {
        return ! $job instanceof SyncJob;
    }

    /**
     * @param  array<array-key, mixed>  $payload
     */
    private static function enter(array $payload): void
    {
        $tenant = $payload['tenant_id'] ?? null;

        $tenant === null ? tenancy()->end() : tenancy()->initialize($tenant);
    }
}
