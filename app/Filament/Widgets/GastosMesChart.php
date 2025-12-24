<?php

namespace App\Filament\Widgets;

use App\Models\Gasto;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class GastosMesChart extends ChartWidget
{
    protected static ?string $heading = 'Gastos do mês';

    protected function getData(): array
    {
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes = Carbon::now()->endOfMonth();

        $gastos = Gasto::query()
            ->where('user_id', Auth::id())
            ->whereBetween('data', [$inicioMes, $fimMes])
            ->selectRaw('DATE(data) as dia, SUM(valor) as total')
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total gasto (R$)',
                    'data' => $gastos->pluck('total'),
                ],
            ],
            'labels' => $gastos->pluck('dia')->map(
                fn ($d) => Carbon::parse($d)->format('d/m')
            ),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    public function getColumnSpan(): int|string
    {
        return 'full';
    }
}
