<?php

namespace App\Services\Audit\Rules;

use App\Services\Audit\Contracts\AuditRuleInterface;

class CalculationRule implements AuditRuleInterface
{
    public function name(): string
    {
        return "Erreurs de calcul";
    }

    public function handle(): array
    {
        return [
            'status' => 'PENDING',
            'message' => 'Audit de calcul en attente des lignes de déclaration.'
        ];
    }
}
