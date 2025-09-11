<?php

namespace Modules\Urgent\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use Modules\Urgent\Entities\Attendance;

class AttendanceExport33 implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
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

        if ($this->pin) {
            $this->totalOvertime = $this->calculateTotalOvertime($this->pin);
            $this->totalDiscounts = $this->calculateTotalDiscounts($this->pin);
        }
    }

    public function collection()
    {
        $query = Attendance::query();

        if ($this->pin) {
            $query->where('pin', $this->pin);
            $this->totalOvertime = $this->calculateTotalOvertime($this->pin);
            $this->totalDiscounts = $this->calculateTotalDiscounts($this->pin);
        }

        if ($this->from && $this->to) {
            try {
                $fromDate = Carbon::createFromFormat('Y-m-d', $this->from)->startOfDay();
                $toDate = Carbon::createFromFormat('Y-m-d', $this->to)->endOfDay();
                $query->whereBetween('date', [$fromDate, $toDate]);
            } catch (\Exception $e) {
                \Log::error("Invalid date range in export: " . $e->getMessage());
            }
            return $query->orderBy('date', 'asc')->get()->map(function ($attendance) {
                return [
                    'PIN' => $attendance->pin,
                    'Check-in Time' => $attendance->check_in ?? 'لايوجد',
                    'Break Check-in Time' => $attendance->break_check_in ?? 'لايوجد',
                    'Break Check-out Time' => $attendance->break_check_out ?? 'لايوجد',
                    'Check-out Time' => $attendance->check_out ?? 'لايوجد',
                    'Date' => $attendance->date->format('d/m/Y'),
                    'Overtime Hours' => $attendance->overtime ?? '0:00',
                    'Discounts_for_lateness' => $attendance->discounts_for_lateness ?? '0:00'
                ];
            });
        }else{
        return $query->get()->map(function ($attendance) {
            return [
                'PIN' => $attendance->pin,
                'Check-in Time' => $attendance->check_in ?? 'لايوجد',
                'Break Check-in Time' => $attendance->break_check_in ?? 'لايوجد',
                'Break Check-out Time' => $attendance->break_check_out ?? 'لايوجد',
                'Check-out Time' => $attendance->check_out ?? 'لايوجد',
                'Date' => $attendance->date->format('d/m/Y'),
                'Overtime Hours' => $attendance->overtime ?? '0:00',
                'Discounts_for_lateness' => $attendance->discounts_for_lateness ?? '0:00'
            ];
        });
    }
    }

    protected function calculateTotalOvertime($pin)
    {
        $query = Attendance::where('pin', $pin);

        if ($this->from && $this->to) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $this->from)->startOfDay();
            $toDate = Carbon::createFromFormat('Y-m-d', $this->to)->endOfDay();
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $attendances = $query->get();

        $totalMinutes = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->overtime) {
                [$hours, $minutes] = explode(':', $attendance->overtime);
                $totalMinutes += $hours * 60 + $minutes;
            }
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }

    protected function calculateTotalDiscounts($pin)
    {
        $query = Attendance::where('pin', $pin);

        if ($this->from && $this->to) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $this->from)->startOfDay();
            $toDate = Carbon::createFromFormat('Y-m-d', $this->to)->endOfDay();
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $attendances = $query->get();

        $totalMinutes = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->discounts_for_lateness) {
                [$hours, $minutes] = explode(':', $attendance->discounts_for_lateness);
                $totalMinutes += $hours * 60 + $minutes;
            }
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }

    protected function calculateGrandTotalOvertime()
    {
        $query = Attendance::query();

        if ($this->from && $this->to) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $this->from)->startOfDay();
            $toDate = Carbon::createFromFormat('Y-m-d', $this->to)->endOfDay();
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $attendances = $query->get();

        $totalMinutes = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->overtime) {
                [$hours, $minutes] = explode(':', $attendance->overtime);
                $totalMinutes += $hours * 60 + $minutes;
            }
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }

    protected function calculateGrandTotalDiscounts()
    {
        $query = Attendance::query();

        if ($this->from && $this->to) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $this->from)->startOfDay();
            $toDate = Carbon::createFromFormat('Y-m-d', $this->to)->endOfDay();
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $attendances = $query->get();

        $totalMinutes = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->discounts_for_lateness) {
                [$hours, $minutes] = explode(':', $attendance->discounts_for_lateness);
                $totalMinutes += $hours * 60 + $minutes;
            }
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }


    public function headings(): array
    {
        $headings = [
            'PIN',
            'Check-in Time',
            'Break Check-in Time',
            'Break Check-out Time',
            'Check-out Time',
            'Date',
            'Overtime Hours',
            'Discounts_for_lateness'
        ];

        if ($this->pin) {
//            $headings[] = 'Total Overtime';
//            $headings[] = 'Total Discounts_for_lateness';
        }

        return $headings;
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Add filter to headers
                $sheet->setAutoFilter(
                    $sheet->calculateWorksheetDimension()
                );

                $lastRow = $sheet->getHighestRow() + 1;

                // ✅ Style definition
                $styleArray = [
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'], // white text
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4CAF50'], // green background
                    ],
                ];

                if ($this->pin) {
                    // Totals for specific PIN
                    $sheet->setCellValue('A' . $lastRow, 'Total for PIN: ' . $this->pin);
                    $sheet->setCellValue('G' . $lastRow, $this->totalOvertime);
                    $sheet->setCellValue('H' . $lastRow, $this->totalDiscounts);
                    $sheet->mergeCells('A' . $lastRow . ':F' . $lastRow);

                    // ✅ Apply style
                    $sheet->getStyle('A' . $lastRow . ':H' . $lastRow)->applyFromArray($styleArray);

                    $lastRow++;
                }

                // Always show Grand Totals
                $grandOvertime = $this->calculateGrandTotalOvertime();
                $grandDiscounts = $this->calculateGrandTotalDiscounts();

                $sheet->setCellValue('A' . $lastRow, 'Grand Total for All Employees');
                $sheet->setCellValue('G' . $lastRow, $grandOvertime);
                $sheet->setCellValue('H' . $lastRow, $grandDiscounts);
                $sheet->mergeCells('A' . $lastRow . ':F' . $lastRow);

                // ✅ Apply style (different color to distinguish)
                $grandStyleArray = [
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'], // white text
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '2196F3'], // blue background
                    ],
                ];
                $sheet->getStyle('A' . $lastRow . ':H' . $lastRow)->applyFromArray($grandStyleArray);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    // Add this method
    public function columnWidths(): array
    {
        return [
            'A' => 10,  // PIN
            'B' => 15,  // Check-In Time
            'C' => 15,  // Check-Out Time
            'D' => 12,  // Date
            'E' => 15,  // Overtime Hours
        ];
    }
}
