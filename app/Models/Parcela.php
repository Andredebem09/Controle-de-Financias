<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Parcela extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'nome',
    'valor_total',
    'quantidade',
    'vencimento',
    'pago',
];


    /**
     * Retorna o valor de cada parcela
     */
    public function valorPorParcela(): float
    {
        return round($this->valor_total / $this->quantidade, 2);
    }

    public function user()
{
    return $this->belongsTo(User::class);
}


    /**
     * Retorna as datas de cada parcela
     */
    public function datasParcelas(): array
    {
        $datas = [];
        $vencimento = Carbon::parse($this->vencimento);

        for ($i = 0; $i < $this->quantidade; $i++) {
            $datas[] = $vencimento->copy()->addMonths($i);
        }

        return $datas;
    }

    
}
