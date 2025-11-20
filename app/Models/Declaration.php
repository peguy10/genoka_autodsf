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
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'submitted_at' => 'datetime',
    ];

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
