<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Stancl\Tenancy\Resolvers\RequestDataTenantResolver;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
    }

    public function json($method, $uri, array $data = [], array $headers = [], $options = 0): TestResponse
    {
        if ($tenant = tenant()) {
            $headers[RequestDataTenantResolver::headerName()] = $tenant->getTenantKey();
        }

        return parent::json($method, $uri, $data, $headers, $options);
    }

    /**
     * Whether the test enters tenants, and so commits what it writes. The tenancy markers say it does.
     */
    protected function entersTenants(): bool
    {
        return false;
    }
}
