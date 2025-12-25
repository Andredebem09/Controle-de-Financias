<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Assinatura extends Model
{
    protected $fillable = [
        'user_id',
        'nome',
        'valor',
        'ativa',
    ];

    protected $casts = [
        'ativa' => 'boolean',
        'valor' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
}
