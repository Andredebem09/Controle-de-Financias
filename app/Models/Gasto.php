<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Gasto extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'descricao',
        'valor',
        'created_at'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parcelas()
{
    return $this->hasMany(Parcela::class);
}



}

