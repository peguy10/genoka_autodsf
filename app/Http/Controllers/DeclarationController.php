<?php

namespace App\Http\Controllers;

use App\Models\Declaration;
use App\Http\Requests\DeclarationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeclarationController extends Controller
{
    /**
     * Vérifie que l'utilisateur est propriétaire de la déclaration
     */
    private function checkOwnership(Declaration $declaration): void
    {
        if ($declaration->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé à cette déclaration.');
        }
    }

    /**
     * Affiche la liste des déclarations de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $declarations = Declaration::query()
            ->where('user_id', Auth::id())
            ->when($request->type, fn($q) => $q->where('declaration_type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->year, fn($q) => $q->where('fiscal_year', $request->year))
            ->when($request->period, fn($q) => $q->where('period', $request->period))
            ->latest()
            ->paginate(15);

        return view('declaration.index', [
            'declarations' => $declarations,
            'filters' => $request->only(['type', 'status', 'year', 'period']),
        ]);
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('declaration.create', [
            'years' => range(date('Y'), date('Y') - 3),
            'periods' => ['Q1', 'Q2', 'Q3', 'Q4'],
            'declarationTypes' => [
                'dsf' => 'DSF (Déclaration Statistique et Fiscale)',
                'tva' => 'TVA (Taxe sur la Valeur Ajoutée)',
                'is' => 'IS (Impôt sur les Sociétés)',
            ],
            'currentYear' => date('Y'),
        ]);
    }

    /**
     * Enregistre une nouvelle déclaration
     */
    public function store(DeclarationRequest $request)
    {
        try {
            DB::beginTransaction();

            $declaration = Declaration::create([
                'user_id' => Auth::id(),
                'declaration_type' => $request->declaration_type,
                'fiscal_year' => $request->fiscal_year,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'notes' => $request->notes,
                'status' => Declaration::STATUS_DRAFT, // Important : définir le statut par défaut
            ]);

            DB::commit();

            return redirect()
                ->route('declarations.index') // Rediriger vers la liste après création
                ->with('success', 'Déclaration créée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création déclaration', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création.');
        }
    }

    /**
     * Affiche une déclaration spécifique
     */
    public function show(Declaration $declaration)
    {
        $this->checkOwnership($declaration);

        return view('declaration.show', compact('declaration'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Declaration $declaration)
    {
        $this->checkOwnership($declaration);

        return view('declaration.edit', [
            'declaration' => $declaration,
            'years' => range(date('Y'), date('Y') - 3),
            'periods' => ['Q1', 'Q2', 'Q3', 'Q4'],
            'declarationTypes' => ['dsf' => 'DSF', 'tva' => 'TVA', 'is' => 'IS'],
        ]);
    }

    /**
     * Met à jour une déclaration
     */
    public function update(DeclarationRequest $request, Declaration $declaration)
    {
        $this->checkOwnership($declaration);

        try {
            DB::beginTransaction();

            $declaration->update([
                'fiscal_year' => $request->fiscal_year,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'notes' => $request->notes,
            ]);

            DB::commit();

            return back()->with('success', 'Déclaration mise à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Soumet une déclaration (change le statut)
     */
    public function submit(Declaration $declaration)
    {
        $this->checkOwnership($declaration);

        if (!in_array($declaration->status, ['draft', 'rejected'])) {
            return back()->with('error', 'Seules les déclarations en brouillon ou rejetées peuvent être soumises.');
        }

        $declaration->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('declarations.show', $declaration)
            ->with('success', 'Déclaration soumise avec succès !');
    }

    /**
     * Supprime une déclaration
     */
    public function destroy(Declaration $declaration)
    {
        $this->checkOwnership($declaration);

        if (!in_array($declaration->status, ['draft', 'rejected'])) {
            return back()->with('error', 'Impossible de supprimer cette déclaration.');
        }

        $declaration->delete();

        return redirect()
            ->route('declarations.index')
            ->with('success', 'Déclaration supprimée.');
    }
}
