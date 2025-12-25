<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Parcela;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class ParcelasCard extends BaseWidget
{
    protected static ?string $pollingInterval = null;
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        $hoje = Carbon::now();

        $inicioFatura = Carbon::create($hoje->year, $hoje->month, 11)->subMonth();
        $fimFatura = Carbon::create($hoje->year, $hoje->month, 10);

        if ($hoje->day <= 10) {
            $inicioFatura->subMonth();
            $fimFatura->subMonth();
        }

        $mesVencimentoFatura = $fimFatura->copy()->addMonth();

        $inicioProximaFatura = $fimFatura->copy()->addDay();
        $fimProximaFatura = $inicioProximaFatura->copy()->addMonth()->subDay();

        // Consulta apenas parcelas do usuário logado
        $parcelas = $this->userQuery(Parcela::class)->get();

        $ativasEsteMes = [];
        $terminamEsteMes = [];
        $todasParcelas = [];
        $continuamMesSeguinte = [];

        foreach ($parcelas as $parcela) {
            $vencimento = Carbon::parse($parcela->vencimento);
            $valorParcela = $parcela->valor_total / $parcela->quantidade;

            $ultimaData = $vencimento->copy()->addMonths($parcela->quantidade - 1);

            $temParcelaFaturaAtual = false;
            $temParcelaProximaFatura = false;

            for ($i = 0; $i < $parcela->quantidade; $i++) {
                $dataVencimento = $vencimento->copy()->addMonths($i);

                if ($dataVencimento->between($inicioFatura, $fimFatura)) {
                    $ativasEsteMes[] = sprintf(
                        '&bull; %s (%d/%d) - R$ %s',
                        $parcela->nome,
                        $i + 1,
                        $parcela->quantidade,
                        number_format($valorParcela, 2, ',', '.')
                    );
                    $temParcelaFaturaAtual = true;
                }

                if ($dataVencimento->between($inicioProximaFatura, $fimProximaFatura)) {
                    $temParcelaProximaFatura = true;
                }
            }

            if ($temParcelaFaturaAtual && $temParcelaProximaFatura) {
                $continuamMesSeguinte[] = sprintf(
                    '&bull; %s - R$ %s',
                    $parcela->nome,
                    number_format($valorParcela, 2, ',', '.')
                );
            }

            if ($ultimaData->between($inicioFatura, $fimFatura)) {
                $terminamEsteMes[] = sprintf(
                    '&bull; %s - R$ %s',
                    $parcela->nome,
                    number_format($valorParcela, 2, ',', '.')
                );
            }

            $mesFaturaFinal = $ultimaData->copy()->addMonth();
            $todasParcelas[] = sprintf(
                '&bull; %s: Fatura de %s - R$ %s/mês',
                $parcela->nome,
                $this->formatarMesAno($mesFaturaFinal),
                number_format($valorParcela, 2, ',', '.')
            );
        }

        return [
            Stat::make(
                'Fatura atual de ' . $this->formatarMesAno($mesVencimentoFatura),
                count($ativasEsteMes)
            )
                ->description(
                    !empty($ativasEsteMes)
                        ? new HtmlString(implode('<br><br>', $ativasEsteMes))
                        : 'Nenhuma parcela nesta fatura'
                )
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),

            Stat::make(
                'Parcelas que acabam na fatura de ' . $this->getNomeMes($mesVencimentoFatura->month),
                count($terminamEsteMes)
            )
                ->description(
                    !empty($terminamEsteMes)
                        ? new HtmlString(implode('<br><br>', $terminamEsteMes))
                        : 'Nenhuma parcela termina nesta fatura'
                )
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),

            Stat::make(
                'Continuam na próxima fatura de ' . $this->getNomeMes($mesVencimentoFatura->copy()->addMonth()->month),
                count($continuamMesSeguinte)
            )
                ->description(
                    !empty($continuamMesSeguinte)
                        ? new HtmlString(implode('<br><br>', $continuamMesSeguinte))
                        : 'Nenhuma parcela continua na próxima fatura'
                )
                ->descriptionIcon('heroicon-m-arrow-right-circle')
                ->color('gray'),

            Stat::make(
                'Término de todas as parcelas',
                count($todasParcelas) . ' parcela(s)'
            )
                ->description(
                    !empty($todasParcelas)
                        ? new HtmlString(implode('<br><br>', $todasParcelas))
                        : 'Nenhuma parcela cadastrada'
                )
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
        ];
    }

    /**
     * Retorna uma query filtrada pelo usuário logado
     */
    protected function userQuery(string $modelClass)
    {
        return $modelClass::where('user_id', Auth::id());
    }

    private function getNomeMes(int $mes): string
    {
        return [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro',
        ][$mes] ?? '';
    }

    private function formatarMesAno(Carbon $data): string
    {
        return $this->getNomeMes($data->month) . '/' . $data->year;
    }
}
