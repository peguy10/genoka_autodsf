<?php

namespace App\Http\Controllers;

use App\Models\AuditAI;
use Illuminate\Http\Request;

class AuditAIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //    return view('audit.index');
    // }

    public function index()
        {
            $audit = new \App\Services\Audit\AuditEngine();

            // Ajouter les règles
            $audit->registerRule(new \App\Services\Audit\Rules\DuplicateRule());
            $audit->registerRule(new \App\Services\Audit\Rules\DateRule());
            $audit->registerRule(new \App\Services\Audit\Rules\CalculationRule());
            $audit->registerRule(new \App\Services\Audit\Rules\TvaRule());

            // Exécuter l’audit
            $results = $audit->run();

            return view('audit-ai.index', compact('results'));
        }


    public function runAndStore()
        {
            $audit = new \App\Services\Audit\AuditEngine();

            $audit->registerRule(new \App\Services\Audit\Rules\DuplicateRule());
            $audit->registerRule(new \App\Services\Audit\Rules\DateRule());
            $audit->registerRule(new \App\Services\Audit\Rules\CalculationRule());
            $audit->registerRule(new \App\Services\Audit\Rules\TvaRule());

            $results = $audit->run();

            // On parcourt les résultats pour enregistrer en base
            foreach ($results as $ruleResult) {
                AuditAI::create([
                    'declaration_id' => null,  // tu mettras le bon ID plus tard
                    'risk_level'     => $ruleResult['result']['status'] ?? 'UNKNOWN',
                    'message'        => json_encode($ruleResult['result']),
                ]);
            }

            return redirect()->back()->with('success', 'Audit enregistré avec succès !');
        }

    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(AuditAI $auditAI)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AuditAI $auditAI)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AuditAI $auditAI)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AuditAI $auditAI)
    {
        //
    }
}
