<?php

namespace App\Services\Audit\Rules;

use App\Services\Audit\Contracts\AuditRuleInterface;

class TvaRule implements AuditRuleInterface
{
    public function name(): string
    {
        return "Vérification TVA";
    }

    public function handle(): array
    {
        return [
            'status' => 'PENDING',
            'message' => 'Audit TVA en attente des données TVA/lignes.'
        ];
    }
}
