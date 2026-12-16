<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class TenancyException extends Exception
{
    public static function cannotCreateRoleWithoutCredentials(): self
    {
        return new self('Set TENANCY_RLS_USERNAME, in lowercase letters, digits and underscores, and TENANCY_RLS_PASSWORD.');
    }

    public static function cannotUseRoleThatGetsAroundRowLevelSecurity(string $username): self
    {
        return new self("The role [{$username}] can get around row-level security: the tenant connection needs a plain login role, NOSUPERUSER NOBYPASSRLS NOREPLICATION NOCREATEROLE, a member of no other role and the owner of no relation.");
    }
}
