<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\ContratanteContract;
use Filament\Support\RawJs;

class ContractGenerationChart extends ChartWidget
{
    public function getHeading(): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString(
            '<style>
                .titleChart {
                font-size: 20px;
                font-weight: 600;
                color: #fbbf24;
                text-decoration: underline;
                display: inline-block;
                cursor: default;
                transition: transform 0.3s ease, background-position 0.6s ease;

                /* O fundo precisa estar aqui desde o início */
                background: linear-gradient(
                    to right, 
                    #fbbf24 0%, 
                    #fbbf24 40%, 
                    #ffffff 50%, 
                    #fbbf24 60%, 
                    #fbbf24 100%
                );
                background-size: 300% 150%;
                background-position: 100% 0;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .titleChart:hover {
                transform: scale(1.02);
                background-position: 0% 0;
            }
            </style>
            <span class="titleChart">
            Contratos Gerados por Mês em ' . now()->year .
            '</span>'
        );
    }

    protected int | string | array $columnSpan = 2;

    protected static bool $isLazy = false;

    protected function getData(): array
    {
        $contracts = ContratanteContract::whereYear('created_at', now()->year)
            ->get(['created_at']);
        
        $months = array_fill(1, 12, 0);

        foreach ($contracts as $contract) {
            $month = $contract->created_at->month;
            $months[$month]++;
        }
        return [
            'datasets' => [
                [
                    'label' => 'Contratos',
                    'data' => array_values($months),
                    'backgroundColor' => '#fbbf24',
                ],
            ],
            'labels' => ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getMaxHeight(): ?string
    {
        return '300px';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'min' => 0,
                    'suggestedMax' => 15,
                    'ticks' => [
                        'stepSize' => 5,
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
