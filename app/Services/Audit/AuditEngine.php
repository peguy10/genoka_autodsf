<?php

namespace App\Services\Audit;

use App\Services\Audit\Contracts\AuditRuleInterface;

class AuditEngine
{
    protected $rules = [];

    public function registerRule(AuditRuleInterface $rule)
    {
        $this->rules[] = $rule;
    }

    public function run()
    {
        $results = [];

        foreach ($this->rules as $rule) {
            $results[] = [
                'rule' => $rule->name(),
                'result' => $rule->handle(),
            ];
        }

        return $results;
    }
}


