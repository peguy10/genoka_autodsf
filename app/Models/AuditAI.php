<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuditAI extends Model
{
    use HasFactory;
    //
    protected $fillable = [
        'declaration_id',
        'risk_level',
        'message',
    ];
    public function declaration()
    {
        return $this->belongsTo(Declaration::class);
    }

}
