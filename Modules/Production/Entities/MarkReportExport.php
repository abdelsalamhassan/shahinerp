<?php

namespace Modules\Production\Entities;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MarkReportExport implements FromView, WithEvents
{
    private $exportData;

    public function __construct($exportData)
    {
        $this->exportData = $exportData;
    }

    public function view(): View
    {
        return view('production::reports.summaryDetails', [
            'exportData' => $this->exportData,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Set header table style
                $sheet->getStyle('A1:F5')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'FFFF00', // Yellow color
                        ],
                    ],
                ]);

                // Set table data style
                $sheet->getStyle('A6:K' . ($this->exportData->count() + 6))->applyFromArray([
                    'font' => [
                        'bold' => false,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => '00FF00', // Green color
                        ],
                    ],
                ]);

                // Set $calTotal style
                $sheet->getStyle('A' . ($this->exportData->count() + 7) . ':K' . ($this->exportData->count() + 7))->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'FF0000', // Red color
                        ],
                    ],
                ]);
            },
        ];
    }
}
