<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Declaration extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'declaration_type',
        'declaration_date',
        'amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dataAccount()
    {
        return $this->hasOne(DataAccount::class);
    }
    public function auditAI()
    {
        return $this->hasOne(AuditAI::class);
    }

}
