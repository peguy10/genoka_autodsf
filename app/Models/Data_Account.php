<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Data_Account extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'declaration_id',
        'data_type',
        'data_source',
        'file_origin',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function declaration()
    {
        return $this->belongsTo(Declaration::class);
    }


}
