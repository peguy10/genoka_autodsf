<?php

namespace App\Http\Controllers;

use App\Models\Declaration;
use App\Http\Requests\DeclarationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

            // Supporter les données envoyées soit au top-level (ex: declaration_type)
            // soit dans l'objet `form_data[...]` afin de ne pas casser les formulaires
            // qui envoient tout dans `form_data`.
            $formData = $request->input('form_data', []);

            $declaration_type = $request->input('declaration_type', $formData['declaration_type'] ?? 'dsf');
            $fiscal_year = $request->input('fiscal_year', $formData['fiscal_year'] ?? date('Y'));
            $period = $request->input('period', $formData['period'] ?? 'Q1');
            $start_date = $request->input('start_date', $formData['start_date'] ?? now()->toDateString());
            // end_date may be provided as date_cloture in form_data
            $end_date = $request->input('end_date', $formData['end_date'] ?? $formData['date_cloture'] ?? now()->toDateString());
            $notes = $request->input('notes', $formData['comments'] ?? $formData['commentaires'] ?? '');

            $declaration = Declaration::create([
                'user_id' => Auth::id(),
                'declaration_type' => $declaration_type,
                'fiscal_year' => $fiscal_year,
                'period' => $period,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'notes' => $notes,
                'status' => Declaration::STATUS_DRAFT, // Important : définir le statut par défaut
                // Stocker aussi les données JSON si présentes
                'form_data' => $formData ?: null,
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

    /**
     * Sauvegarde automatique du brouillon
     */
    public function autoSave(Request $request)
    {
        try {
            // Récupérer form_data d'abord (s'il est envoyé)
            $formData = $request->input('form_data', []);

            // fiscal_year et period peuvent être envoyés au top-level ou dans form_data
            $fiscal_year = $request->input('fiscal_year', $formData['fiscal_year'] ?? null);
            $period = $request->input('period', $formData['period'] ?? null);

            // Validation légère : conserver comportement précédent mais accepter nested form_data
            $validator = \Illuminate\Support\Facades\Validator::make([
                'fiscal_year' => $fiscal_year,
                'period' => $period,
                'form_data' => $formData
            ], [
                'fiscal_year' => 'required|integer',
                'period' => 'required|string',
                'form_data' => 'required|array'
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            // Cherche un brouillon existant ou crée un nouveau
            $declaration = Declaration::firstOrCreate(
                [
                    'user_id' => Auth::id(),
                    'status' => Declaration::STATUS_DRAFT,
                    'fiscal_year' => $fiscal_year,
                    'period' => $period
                ],
                [
                    'declaration_type' => $formData['declaration_type'] ?? 'dsf',
                    'start_date' => now(),
                    'end_date' => now(),
                ]
            );

            // Met à jour les données JSON et quelques totaux
            $declaration->update([
                'form_data' => $formData,
                'total_revenue' => $formData['cr_ventes'] ?? 0,
                'total_expenses' => (
                    ($formData['cr_achats'] ?? 0) +
                    ($formData['cr_loyers'] ?? 0) +
                    ($formData['cr_salaires'] ?? 0)
                )
            ]);

            return response()->json([
                'success' => true,
                'declaration_id' => $declaration->id,
                'message' => 'Brouillon sauvegardé'
            ]);
        } catch (\Exception $e) {
            Log::error('Sauvegarde auto échouée', ['error' => $e->getMessage()]);
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Génère le fichier DSF Excel
     */
    public function generateDSF(Declaration $declaration)
    {
        $this->checkOwnership($declaration);

        $spreadsheet = new Spreadsheet();

        // PAGE DE GARDE
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('PAGE DE GARDE');
        $sheet->setCellValue('A1', 'PAGE DE GARDE');
        $sheet->setCellValue('A9', 'EXERCICE CLOS LE :');
        $sheet->setCellValue('C9', $declaration->end_date->format('d/m/Y'));
        $sheet->setCellValue('A10', 'DESIGNATION DE L\'ENTITE');
        $sheet->setCellValue('C10', $declaration->form_data['denomination'] ?? '');

        // BILAN SMT
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Bilan SMT');
        $sheet2->setCellValue('A1', 'Désignation entité');
        $sheet2->setCellValue('B1', $declaration->form_data['denomination'] ?? '');
        $sheet2->setCellValue('A4', 'BILAN SMT');
        $sheet2->setCellValue('A7', 'Immobilisation(1)');
        $sheet2->setCellValue('C7', $declaration->form_data['actif_immobilisations_n'] ?? 0);
        $sheet2->setCellValue('F7', 'Capital');
        $sheet2->setCellValue('H7', $declaration->form_data['passif_capital'] ?? 0);

        // Plus de feuilles... (tu continues avec les 31 feuilles)

        // COMPTES DE RESULTAT
        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('COMPTES DE RESULTAT');
        $sheet3->setCellValue('A7', 'Recettes sur ventes');
        $sheet3->setCellValue('D7', $declaration->form_data['cr_ventes'] ?? 0);

        // Header pour le téléchargement
        $filename = 'DSF_' . ($declaration->form_data['denomination'] ?? 'Entite') . '_' . $declaration->fiscal_year . '.xlsx';

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', 'attachment;filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }
}
