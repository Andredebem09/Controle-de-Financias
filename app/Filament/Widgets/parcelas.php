<?php

namespace App\Filament\Widgets;

use App\Models\Gasto;
use App\Models\Parcela;
use App\Models\Assinatura;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class Parcelas extends ChartWidget
{
    protected static ?string $heading = 'Gastos mensais projetados (Faturas)';
    protected static ?int $sort = 6;

    public function getColumnSpan(): int|string
    {
        return 'full';
    }

    protected function getData(): array
    {
        $userId = Auth::id();
        $hoje = Carbon::now();

        $parcelas = $this->userQuery(Parcela::class)->get();
        $gastos = $this->userQuery(Gasto::class)->get();
        $assinaturas = $this->userQuery(Assinatura::class)->where('ativa', true)->get();

        $anoAtual = $hoje->year;
        $mesInicial = Carbon::create($anoAtual, 1, 1);
        $mesFinal = Carbon::create($anoAtual, 12, 31);

        foreach ($parcelas as $parcela) {
            $ultimaData = Carbon::parse($parcela->vencimento)->addMonths($parcela->quantidade - 1);
            if ($ultimaData->greaterThan($mesFinal)) {
                $mesFinal = $ultimaData->copy()->startOfMonth();
            }
        }

        $labels = [];
        $parcelasData = [];
        $gastosData = [];

        $mesAtual = $mesInicial->copy();
        $index = 0;

        while ($mesAtual->lessThanOrEqualTo($mesFinal)) {

              $labels[] = $mesAtual->format('M/Y') 
           . ' (Venc: ' . $mesAtual->copy()->day(10)->format('d/m/Y') . ')';


            $parcelasData[$index] = 0;
            $gastosData[$index] = 0;

            $mesAtual->addMonth();
            $index++;
        }

        $totalMeses = count($labels);
        $getIndex = fn($data) => $mesInicial->diffInMonths(Carbon::parse($data));


        foreach ($gastos as $gasto) {
            $idx = $getIndex($gasto->created_at);
            if ($idx >= 0 && $idx < $totalMeses) {
                $gastosData[$idx] += $gasto->valor;
            }
        }

        foreach ($parcelas as $parcela) {
            $valorParcela = $parcela->valor_total / $parcela->quantidade;
            $vencimento = Carbon::parse($parcela->vencimento);

            for ($i = 0; $i < $parcela->quantidade; $i++) {
                $mesCobranca = $vencimento->copy()->addMonths($i + 1);
                $idx = $getIndex($mesCobranca);
                if ($idx >= 0 && $idx < $totalMeses) {
                    $parcelasData[$idx] += $valorParcela;
                }
            }
        }

        foreach ($assinaturas as $assinatura) {
            for ($i = 0; $i < $totalMeses; $i++) {
                $parcelasData[$i] += $assinatura->valor;
            }
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Parcelas',
                    'data' => array_values($parcelasData),
                    'backgroundColor' => 'rgba(54, 162, 235, 0.7)',
                    'borderColor' => 'rgb(54, 162, 235)',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Gastos',
                    'data' => array_values($gastosData),
                    'backgroundColor' => 'rgba(255, 99, 132, 0.7)',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],
        ];
    }

    protected function extraJsOptions(): ?string
    {
        return <<<'JS'
        {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': R$ ' +
                                context.parsed.y.toFixed(2).replace('.', ',');
                        },
                        footer: function(items) {
                            let total = 0;
                            items.forEach(i => total += i.parsed.y);
                            return 'Total: R$ ' + total.toFixed(2).replace('.', ',');
                        }
                    }
                }
            }
        }
        JS;
    }

    /**
     * Query helper para filtrar pelo usuário logado
     */
    protected function userQuery(string $modelClass)
    {
        return $modelClass::where('user_id', Auth::id());
    }
}
