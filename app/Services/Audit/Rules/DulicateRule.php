<?php

namespace App\Services\Audit\Rules;

use App\Models\Declaration;
use App\Services\Audit\Contracts\AuditRuleInterface;

class DuplicateRule implements AuditRuleInterface
{
    public function name(): string
    {
        return "Détection des doublons";
    }

    public function handle(): array
    {
        // EN ATTENTE des modèles complets
        // Pour l'instant, on vérifie juste les doublons de declaration_type + date

        $doublons = Declaration::select('declaration_type', 'declaration_date')
            ->groupBy('declaration_type', 'declaration_date')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        return [
            'status' => $doublons->isEmpty() ? 'OK' : 'ANOMALY',
            'doublons' => $doublons
        ];
    }
}
