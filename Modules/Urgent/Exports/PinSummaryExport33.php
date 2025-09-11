<?php

namespace Modules\Urgent\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Modules\Urgent\Entities\Attendance;
use Carbon\Carbon;

class PinSummaryExport33 implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize, WithStyles
{
    protected $pin;
    protected $totalOvertime;
    protected $from;
    protected $to;
    protected $totalDiscounts;

    public function __construct($pin = null, $from = null, $to = null)
    {
        $this->pin = $pin;
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $query = Attendance::query()
            ->selectRaw('pin, 
            SUM(
                CASE WHEN overtime IS NOT NULL THEN 
                    SUBSTRING_INDEX(overtime, ":", 1) * 60 + 
                    SUBSTRING_INDEX(overtime, ":", -1) 
                ELSE 0 END
            ) as total_overtime_minutes,
            SUM(
                CASE WHEN discounts_for_lateness IS NOT NULL THEN 
                    SUBSTRING_INDEX(discounts_for_lateness, ":", 1) * 60 + 
                    SUBSTRING_INDEX(discounts_for_lateness, ":", -1) 
                ELSE 0 END
            ) as total_discounts_minutes')
            ->groupBy('pin');

        if ($this->pin) {
            $query->where('pin', $this->pin);
        }

        if ($this->from && $this->to) {
            try{
                $fromDate = Carbon::createFromFormat('Y-m-d', $this->from)->startOfDay();
                $toDate   = Carbon::createFromFormat('Y-m-d', $this->to)->endOfDay();
                $query->whereBetween('date', [$fromDate, $toDate]);
            }catch(\Exception $e){
                \Log::error("Invalid date range in export: ".$e->getMessage());
            }
        }
            $rows = $query->get()->map(function ($attendance) {
                return [
                    'PIN' => $attendance->pin,
                    'Total Overtime' => $this->minutesToTime($attendance->total_overtime_minutes),
                    'Total Discounts' => $this->minutesToTime($attendance->total_discounts_minutes)
                ];
            });
            return $rows;
    }

    public function headings(): array
    {
        return [
            'PIN',
            'Total Overtime',
            'Total Discounts'
        ];
    }

    protected function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return sprintf('%d:%02d', $hours, $remainingMinutes);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->setAutoFilter(
                    $sheet->calculateWorksheetDimension()
                );
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Header row
        ];
    }
}
