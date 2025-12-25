<?php

namespace App\Filament\Widgets;

use App\Models\Gasto;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SaldoFinanceiro extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    public function getColumnSpan(): int|array
    {
        return 1;
    }

    protected function getStats(): array
    {
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes = Carbon::now()->endOfMonth();

        $gastosMes = $this->userQuery(Gasto::class)
            ->whereBetween('created_at', [$inicioMes, $fimMes])
            ->sum('valor');

        $saldo = $gastosMes;

        return [
            Stat::make('Gastos do mês Atual', 'R$ ' . number_format($saldo, 2, ',', '.'))
                ->description('Gastos do mês atual')
                ->color($saldo < 0 ? 'danger' : 'info'),
        ];
    }

    /**
     * Retorna uma query filtrada pelo usuário logado
     */
    protected function userQuery(string $modelClass)
    {
        return $modelClass::where('user_id', Auth::id());
    }
}
