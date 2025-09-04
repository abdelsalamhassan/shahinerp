<?php

// app/Imports/AttendanceImport33.php
namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class AttendanceImport33 implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $collection
    */

    public $rows = [];

    public function collection(Collection $rows)
    {
        $this->rows = $rows->map(function ($row) {
            return [
                'pin' => $row['pin'] ?? null,
                'time' => $this->normalizeTime($row['time'] ?? null),
                'date' => $this->normalizeDate($row['date'] ?? null)
            ];
        })->toArray();

        \Log::info("Successfully imported ".count($this->rows)." raw rows");
    }

    protected function normalizeTime($time)
    {
        // Handle Excel numeric time values
        if (is_numeric($time)) {
            $totalSeconds = $time * 86400; // Convert fraction of day to seconds
            $hours = floor($totalSeconds / 3600);
            $minutes = floor(($totalSeconds % 3600) / 60);
            return sprintf('%02d:%02d', $hours, $minutes);
        }
        return $time;
    }

    protected function normalizeDate($date)
    {
        if (empty($date)) {
            return null;
        }

        try {
            if (is_numeric($date)) {
                // Handle Excel numeric date values
                return Carbon::createFromFormat('Y-m-d', '1900-01-01')
                    ->addDays((int)$date - 2)
                    ->format('Y-m-d');
            }

            // If already in Y-m-d format, return as is
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                return $date;
            }

            // Handle day/month/year format (25/01/2025)
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
                return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
            }

            // Handle month/day/year format (01/25/2025)
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
                return Carbon::createFromFormat('m/d/Y', $date)->format('Y-m-d');
            }

            // Parse other formats
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            \Log::error("Date normalization failed for '{$date}': ".$e->getMessage());
            return null;
        }
    }

    public function getRows()
    {
        return $this->rows;
    }
}
