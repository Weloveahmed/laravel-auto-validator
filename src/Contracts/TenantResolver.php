<?php

namespace Weloveahmed\AutoValidator\Contracts;

interface TenantResolver
{
    /**
     * Check if tenancy is enabled for the current request.
     */
    public function enabled(): bool;

    /**
     * Get the current tenant ID.
     */
    public function tenantId(): mixed;

    /**
     * Get the tenant column name (e.g., 'tenant_id').
     */
    public function tenantKeyName(): string;
}
