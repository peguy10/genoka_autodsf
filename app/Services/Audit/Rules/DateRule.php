<?php

namespace App\Services\Audit\Rules;

use App\Models\Declaration;
use App\Services\Audit\Contracts\AuditRuleInterface;

class DateRule implements AuditRuleInterface
{
    public function name(): string
    {
        return "Incohérences de dates";
    }

    public function handle(): array
    {
        // En attente du modèle Paiement
        // On renvoie une structure vide mais prête à être complétée

        return [
            'status' => 'PENDING',
            'message' => 'Audit des dates en attente du module Paiement.'
        ];
    }
}
