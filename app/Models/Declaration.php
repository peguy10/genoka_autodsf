<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Declaration extends Model
{
    use HasFactory;

    // Statuts
    const STATUS_DRAFT = 'draft';
    const STATUS_VALIDATED = 'validated';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';

    // Types
    const TYPE_DSF = 'dsf';
    const TYPE_TVA = 'tva';
    const TYPE_IS = 'is';

    protected $fillable = [
        'user_id',
        'declaration_type',
        'fiscal_year',
        'period',
        'start_date',
        'end_date',
        'status',
        'notes',
        'submitted_at',
        'total_revenue',
        'total_expenses',
        'tax_amount',
        'form_data',
        'audit_results',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'submitted_at' => 'datetime',
        'form_data' => 'array', // Important ! Laravel gère le JSON automatiquement
        'audit_results' => 'array',
    ];

    /**
     * Accesseur pour form_data avec valeurs par défaut
     * Retourne TOUTES les données du formulaire DSF avec des valeurs par défaut
     */
    public function getFormDataAttribute($value)
    {
        // Construire les valeurs par défaut
        $defaults = [
            // ==========================================
            // ÉTAPE 1 : INFORMATIONS DE L'ENTREPRISE
            // ==========================================
            'denomination' => '',
            'sigle' => '',
            'ifu' => '',
            'date_cloture' => date('Y-12-31'),
            'adresse' => '',
            'activite' => '',
            'registre_commerce' => '',
            'caisse_sociale' => '',
            'code_activite' => '',
            'telephone' => '',
            'email' => '',

            // ==========================================
            // ÉTAPE 2 : BILAN - ACTIF (Exercice N)
            // ==========================================
            'actif_immobilisations_n' => 0,
            'actif_stocks_n' => 0,
            'actif_clients_n' => 0,
            'actif_caisse_n' => 0,
            'actif_banque_n' => 0,

            // BILAN - ACTIF (Exercice N-1)
            'actif_immobilisations_n1' => 0,
            'actif_stocks_n1' => 0,
            'actif_clients_n1' => 0,
            'actif_caisse_n1' => 0,
            'actif_banque_n1' => 0,

            // ==========================================
            // ÉTAPE 2 : BILAN - PASSIF
            // ==========================================
            'passif_capital' => 0,
            'passif_emprunt' => 0,
            'passif_fournisseurs' => 0,

            // ==========================================
            // ÉTAPE 3 : COMPTE DE RÉSULTAT
            // ==========================================
            'cr_ventes' => 0,
            'cr_autres_recettes' => 0,
            'cr_achats' => 0,
            'cr_loyers' => 0,
            'cr_salaires' => 0,
            'cr_impots' => 0,
            'cr_materiels' => 0,
            'cr_matières' => 0,
            'cr_autres_charges' => 0,
            'cr_var_stocks' => 0,
            'cr_var_creances' => 0,
            'cr_var_dettes' => 0,
            'cr_dotations' => 0,

            // ==========================================
            // ÉTAPE 4 : CALCULS FISCAUX
            // ==========================================
            'psge_total_reintegrations_input' => 0,
            'psge_total_deductions_input' => 0,
            'psge_deficits' => 0,
            'is_taux' => 30,
            'is_acomptes' => 0,
            'mp_ca' => 0,

            // ==========================================
            // ÉTAPE 5 : TVA & ACCISES
            // ==========================================
            'tva_base_normale' => 0,
            'tva_base_zero' => 0,
            'tva_deductible' => 0,
            'accise_produit_1' => '',
            'accise_base_1' => 0,
            'accise_taux_1' => 0,
            'accise_produit_2' => '',
            'accise_base_2' => 0,
            'accise_taux_2' => 0,
            'accise_produit_3' => '',
            'accise_base_3' => 0,
            'accise_taux_3' => 0,

            // ==========================================
            // ÉTAPE 6 : VERSEMENTS & ACOMPTES
            // ==========================================
            'versement_precompte' => 0,
            'versement_acompte_prin' => 0,
            'versement_acompte_comp' => 0,

            // ==========================================
            // ÉTAPE 7 : NOTES ANNEXES
            // ==========================================
            'note1_total' => 0,
            'note2_total' => 0,
            'note3_creances_total' => 0,
            'note3_dettes_total' => 0,

            // ==========================================
            // ÉTAPE 8 : COMMENTAIRES
            // ==========================================
            'commentaires' => '',
        ];

        // Si $value est déjà un tableau (rare), on l'utilise tel quel, sinon on décode le JSON.
        $stored = [];
        if (is_array($value)) {
            $stored = $value;
        } elseif ($value !== null && $value !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) $stored = $decoded;
        }

        // Fusionner (stored overrides defaults) pour garantir que toutes les clés existent
        return array_replace($defaults, $stored);
    }

    /**
     * Mutateur pour form_data
     * Laravel gère automatiquement la conversion en JSON
     */
    public function setFormDataAttribute($value)
    {
        $this->attributes['form_data'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Vérifie si la déclaration peut être modifiée
     */
    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REJECTED]);
    }

    /**
     * Vérifie si la déclaration peut être soumise
     */
    public function canBeSubmitted(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /**
     * Retourne l'icône correspondant au statut
     */
    public function getStatusIcon(): string
    {
        return match($this->status) {
            self::STATUS_DRAFT => '📝',
            self::STATUS_VALIDATED => '✓',
            self::STATUS_SUBMITTED => '📤',
            self::STATUS_ACCEPTED => '✓',
            self::STATUS_REJECTED => '❌',
            default => '',
        };
    }

    /**
     * Retourne le label lisible du statut
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            self::STATUS_DRAFT => 'Brouillon',
            self::STATUS_VALIDATED => 'Validée',
            self::STATUS_SUBMITTED => 'Soumise',
            self::STATUS_ACCEPTED => 'Acceptée',
            self::STATUS_REJECTED => 'Rejetée',
            default => ucfirst($this->status),
        };
    }

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
