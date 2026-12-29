<?php

declare(strict_types=1);

use Tests\Concerns\RefreshDatabaseWithTenancy;
use Tests\Concerns\RunsInTenant;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabaseWithTenancy::class)->in('Feature', 'Unit', 'Architecture');
uses(RunsInTenant::class)->in('Feature/Tenanted', 'Unit/Tenanted');
