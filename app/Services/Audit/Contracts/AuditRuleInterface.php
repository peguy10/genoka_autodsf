<?php

namespace App\Services\Audit\Contracts;

interface AuditRuleInterface
{
    /**
     * Exécute la règle d'audit.
     */
    public function handle(): array;

    /**
     * Nom lisible de la règle.
     */
    public function name(): string;
}
