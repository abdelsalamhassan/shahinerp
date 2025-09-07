<?php

namespace Modules\Urgent\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

use function Symfony\Component\Filesystem\exists;
use Yajra\DataTables\DataTables;

use Modules\Urgent\Entities\Attendance;
use App\Imports\AttendanceImport33;

use App\Exports\AttendanceExport33;
use App\Exports\PinSummaryExport33;
use Carbon\Carbon;


class AttendanceDataController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function uploadForm()
    {
        $pageTitle="Upload Attendance File";
        return view('urgent::attend.attendance-upload',compact('pageTitle'));
    }

    public function index(Request $request)
    {
        $pageTitle = "سجلات الغياب";
        $searchPin = $request->input('pin') ?? $request->query('pin', '');

        if ($request->ajax() || $request->wantsJson()) {
            $query = Attendance::select('attendances.*')->orderBy('date', 'asc');

            // Check both request input and query for the pin
            $pin = $request->input('pin') ?? $request->query('pin');
            if (!empty($pin)) {
                $query->where('pin', $pin);
                \Log::info('Filtering by PIN: ' . $pin . ' - Found records: ' . $query->count());
            }

            // this check of using a built-in DataTable search text box.
            if ($request->has('search') && $request->search['value']) {
                $query->where('pin', 'like', '%' . $request->search['value'] . '%');
            }

            $from = $request->input('from_date');
            $to = $request->input('to_date');

            if ($from && $to) {
                try {
                    $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
                    $toDate = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();

                    $query->whereBetween('date', [$fromDate, $toDate]);
                } catch (\Exception $e) {
                    \Log::error("Invalid date format in request: " . $e->getMessage());
                }
            }

            return DataTables::of($query)
                ->with([
                    'total_overtime' => !empty($pin) ? $this->calculateTotalOvertime($pin) : '0:00',
                    'total_discounts' => !empty($pin) ? $this->calculateTotalDiscounts($pin) : '0:00',
                    'grand_overtime' => $this->calculateGrandTotalOvertime(),
                    'grand_discounts' => $this->calculateGrandTotalDiscounts()
                ])
                    // ... rest of your existing DataTable configuration ...

//                ->addColumn('check_in', function($row) {
//                    return $row->check_in ?? 'لايوجد';
//                })
                ->addColumn('check_in', function($row) {
                    return $row->check_in ? \Carbon\Carbon::parse($row->check_in)->format('H:i:s') : 'لايوجد';
                })
                ->addColumn('break_check_in', function($row) {
                    return $row->break_check_in ? \Carbon\Carbon::parse($row->break_check_in)->format('H:i:s') : 'لايوجد';
                })
                ->addColumn('break_check_out', function($row) {
                    return $row->break_check_out ? \Carbon\Carbon::parse($row->break_check_out)->format('H:i:s') : 'لايوجد';
                })
                ->addColumn('check_out', function($row) {
                    return $row->check_out ? \Carbon\Carbon::parse($row->check_out)->format('H:i:s') : 'لايوجد';
                })
                ->addColumn('date', function($row) {
                    return $row->date ? $row->date->format('d/m/Y') : '';
                })
                ->addColumn('overtime', function($row) {
                    return $row->overtime ?? '0:00';
                })
                ->addColumn('discounts_for_lateness', function($row) {
                    return $row->discounts_for_lateness ?? '0:00';
                })
                ->rawColumns(['check_in', 'break_check_in', 'break_check_out', 'check_out',
                    'date', 'overtime', 'discounts_for_lateness'])
                ->addIndexColumn()
                ->make(true);
        }
        /*
        return view('urgent::attend.attendanceTable-view', [
            'searchPin' => $request->query('pin', ''),
            'totalOvertime' => $this->calculateTotalOvertime($request->query('pin')),
            'pageTitle' => $pageTitle
        ]);
        */
        return view('urgent::attend.attendanceTable-view', [
            'searchPin' => $searchPin,
            'totalOvertime' => $this->calculateTotalOvertime($searchPin),
            'totalDiscounts' => $this->calculateTotalDiscounts($searchPin),
            'pageTitle' => $pageTitle
        ]);
    }


    public function storeAttendanceData(array $processedData)
    {
        if (empty($processedData)) {
            \Log::error("Attempted to store empty dataset");
            return;
        }

        \Log::info("Starting to store ".count($processedData)." records");

        try {
            DB::connection('shahin_erp_db')->beginTransaction();

            $chunkSize = 500;
            $chunks = array_chunk($processedData, $chunkSize);

            foreach ($chunks as $chunkIndex => $chunk) {
                \Log::info("Processing chunk ".($chunkIndex+1)." of ".count($chunks));

                \Log::debug('First row in this chunk:', ['row' => $chunk[0]]);
                \Log::debug('Column count:', ['count' => count($chunk[0])]);

                // Convert empty strings to null for time fields
                foreach ($chunk as &$row) {
                    $row['check_in'] = empty($row['check_in']) ? null : $row['check_in'];
                    $row['check_out'] = empty($row['check_out']) ? null : $row['check_out'];
                    $row['break_check_in'] = empty($row['break_check_in']) ? null : $row['break_check_in'];
                    $row['break_check_out'] = empty($row['break_check_out']) ? null : $row['break_check_out'];
                }

                DB::connection('shahin_erp_db')
                    ->table('attendances')
                    ->upsert(
                        $chunk,
                        ['pin', 'date'], // Unique key
                        ['check_in', 'check_out', 'break_check_in', 'break_check_out',
                            'overtime', 'discounts_for_lateness', 'updated_at'] // Fields to update
                    );
            }

            DB::connection('shahin_erp_db')->commit();

            $count = DB::connection('shahin_erp_db')
                ->table('attendances')
                ->count();

            \Log::info("Successfully stored $count records");

        } catch (\Exception $e) {
            DB::connection('shahin_erp_db')->rollBack();
            \Log::error("Database error: ".$e->getMessage());
            throw $e;
        }
    }


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function process(Request $request)
    {
        \Log::info('Starting file processing');
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:10240'
        ]);

        try {
            /*
            if(!Auth::user()->hasPermission('Attendances','Create')){
                abort(403);
            }
            */

            $file = $request->file('file');

            // ✅ Step 1: Generate a unique hash of the file contents
            $fileHash = hash_file('sha256', $file->getRealPath());

            // ✅ Step 2: Check if this file was already processed
            $alreadyProcessed = DB::table('processed_files')
                ->where('file_hash', $fileHash)
                ->exists();

            if ($alreadyProcessed) {
                return response()->json([
                    'success' => false,
                    'status' => 409,
                    'errors' => ['لا يمكن معالجة هذا الملف لأنه تم استيراده مسبقًا'],
                    'message' => 'This file has already been processed before'
                ], 409);
            }

            // ✅ Step 3: Continue processing
            $import = new AttendanceImport33();
            Excel::import($import, $file);

            \Log::info('Raw imported rows:', $import->getRows());
            $processedData = $this->processAttendanceData($import->getRows());
            \Log::info('Processed data:', $processedData);

            $this->storeAttendanceData($processedData);

            // Verify storage
            $dbCount = DB::connection('shahin_erp_db')
                ->table('attendances')
                ->count();

            \Log::info("Records in database after storage: " . $dbCount);

            if ($dbCount === 0) {
                \Log::error("No records were stored in database!");
                return response()->json([
                    'success' => false,
                    'message' => 'Data processed but not stored in database'
                ], 500);
            }

            // ✅ Step 4: Save file info to "processed_files"
            DB::table('processed_files')->insert([
                'file_name' => $file->getClientOriginalName(),
                'file_hash' => $fileHash,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'status' => 200,
                'errors' => [],
                'message' => "Successfully processed " . count($processedData) . " records",
                'data' => [
                    'redirect_url' => route('attendance.index')
                ]
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Processing error: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'status' => 500,
                'errors' => ['فشلت عملية الاضافه'],
                'message' => 'Error processing file: ' . $e->getMessage()
            ], 500);
        }
    }

//    public function create()
//    {
//        return view('urgent::create');
//    }
    protected $groupedData = []; // Add as a class property

    // Work hours configuration
    protected $workStart = '07:00:00';
    protected $workEnd = '17:00:00';
    protected $breakStart = '11:55:00';
    protected $breakEnd = '13:05:00';

    // Add this method
    public function getGroupedData()
    {
        return $this->groupedData;
    }

    public function normalizePin($pin)
    {
        // Handle any PIN formatting issues
        return is_numeric($pin) ? (int)$pin : $pin;
    }

    public function parseTime($value)
    {
        if (empty($value)) {
            \Log::warning("Empty time value received");
            return null;
        }

        // Handle "لايوجد" case
        if ($value === 'لايوجد') {
            return null;
        }

        try {
            // If already a Carbon instance
            if ($value instanceof \Carbon\Carbon) {
                return $value;
            }

            // If already in H:i:s format
            if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
                return \Carbon\Carbon::createFromFormat('H:i:s', $value);
            }

            // If in H:i format
            if (preg_match('/^\d{2}:\d{2}$/', $value)) {
                return \Carbon\Carbon::createFromFormat('H:i', $value);
            }

            // Fallback to natural parsing
            return \Carbon\Carbon::parse($value);

        } catch (\Exception $e) {
            \Log::error("Time parsing failed for '{$value}': ".$e->getMessage());
            return null;
        }
    }

    protected function parseDateFromNormalized($dateStr)
    {
        if (empty($dateStr)) {
            return null;
        }

        try {
            // The date should already be in Y-m-d format from the import
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
                return Carbon::createFromFormat('Y-m-d', $dateStr);
            }

            // Fallback to other formats if needed
            $formats = [
                'd/m/Y', // 25/01/2025
                'm/d/Y', // 01/25/2025
                'Y-m-d', // 2025-01-25
                'Y/m/d'  // 2025/01/25
            ];

            foreach ($formats as $format) {
                try {
                    $date = Carbon::createFromFormat($format, $dateStr);
                    if ($date !== false) {
                        return $date;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            return null;
        } catch (\Exception $e) {
            \Log::error("Date parsing failed for '{$dateStr}': ".$e->getMessage());
            return null;
        }
    }


    public function processAttendanceData(array $rows)
    {
        \Log::info("Starting processing of ".count($rows)." rows");
        $processed = [];
        $this->groupedData = [];

        // First pass: Group by pin and date
        foreach ($rows as $index => $row) {
            try {
                $pin = $this->normalizePin($row['pin'] ?? null);
                $time = $this->parseTime($row['time'] ?? null);
                $dateStr = $row['date'] ?? null;

                if (!$pin || !$time || !$dateStr) {
                    \Log::warning("Skipping row $index - invalid data", [
                        'pin' => $row['pin'] ?? null,
                        'time' => $row['time'] ?? null,
                        'date' => $dateStr
                    ]);
                    continue;
                }

                // Parse the date from the normalized Y-m-d format
                try {
                    $date = Carbon::createFromFormat('Y-m-d', $dateStr);
                    if (!$date) {
                        throw new \Exception("Invalid date format");
                    }
                } catch (\Exception $e) {
                    \Log::warning("Invalid date format for row $index: ".$dateStr);
                    continue;
                }

                $dateKey = $date->format('Y-m-d');
                $groupKey = $pin.'-'.$dateKey;

                if (!isset($this->groupedData[$groupKey])) {
                    $this->groupedData[$groupKey] = [
                        'pin' => $pin,
                        'date' => $date,
                        'times' => []
                    ];
                }

                $this->groupedData[$groupKey]['times'][] = $time;
            } catch (\Exception $e) {
                \Log::error("Error processing row $index: ".$e->getMessage());
                continue;
            }
        }

        // Second pass: Process each employee's daily records
        foreach ($this->groupedData as $data) {
            try {
                // Sort all times chronologically
                usort($data['times'], function($a, $b) {
                    return $a->gt($b) ? 1 : -1;
                });

                $record = $this->determineTimeSlots($data['pin'], $data['date'], $data['times']);
                $processed[] = $record;
            } catch (\Exception $e) {
                \Log::error("Error grouping data for PIN {$data['pin']}: ".$e->getMessage());
                continue;
            }
        }

        \Log::info("Successfully processed ".count($processed)." attendance records");
        return $processed;
    }

    protected function determineTimeSlots($pin, $date, array $times)
    {
        $record = [
            'pin' => $pin,
            'date' => $date->format('Y-m-d'),
            'check_in' => null , // Changed from 'لايوجد'
            'break_check_in' => null, // Changed from 'لايوجد'
            'break_check_out' => null, // Changed from 'لايوجد'
            'check_out' => null, // Changed from 'لايوجد'
            'overtime' => '0:00',
            //'overtime' => null,
            'discounts_for_lateness' => '0:00'
            //'discounts_for_lateness' => null
        ];

        $workLateMinutes = 0;
        $breakLateMinutes = 0;
        $overtime = 0;
        $count = count($times);

       // foreach ($times as $time) {

        /// Handle special cases for 1-3 fingerprints
         //$this->handleSpecialCases($record, $times);

            // If we have exactly 1 fingerprint
            if ($count == 1 ) {
                $time = $times[0];
                $hour = $time->hour;
                $minute = $time->minute;
                $timeStr = $time->format('H:i:s');

                // Morning check-in (7:00 AM - 12:00 PM)
                if ($hour < 12 || ($hour == 12 && $minute == 0)) {
                    $record['check_in'] = $timeStr;
                } else {
                    // Afternoon check-out (after 12:00 PM)
                    $record['check_out'] = $timeStr;
                }

                // Override lateness and overtime to "لايوجد"
                $record['overtime'] = null;
                $record['discounts_for_lateness'] = null;

               // return $record; // no need to process further
            }
            // If we have exactly 2 fingerprints
            elseif ($count === 2) {
            $first = $times[0];
            $second = $times[1];
           // $checkIN_workLateMinutes = 0;
           // $checkOut_workLateMinutes = 0;

            // Case A:Two Fingerprints and both fingerprints are before or equal 12:00 PM.
            $bothBeforeNoon =
                ($first->hour < 12 || ($first->hour == 12 && $first->minute == 0)) &&
                ($second->hour < 12 || ($second->hour == 12 && $second->minute == 0));

            if ($bothBeforeNoon) {
                // Sub-case 1: two distinct fingerprints
                if ($first->format('H:i:s') !== $second->format('H:i:s')) {
                    $record['check_in'] = $first->format('H:i:s');
                    $record['check_out'] = $second->format('H:i:s');

                    // Late check-in
                    if ($first->gt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                        //$checkIN_workLateMinutes += $first->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workStart));
                        $workLateMinutes += $first->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workStart));
                    }

                    // Early check-out
                    if ($second->lt(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                       // $checkOut_workLateMinutes += Carbon::createFromFormat('H:i:s', $this->workEnd)->diffInMinutes($second);
                        $workLateMinutes += Carbon::createFromFormat('H:i:s', $this->workEnd)->diffInMinutes($second);
                    }

                    $record['overtime'] = null;
                    //$record['discounts_for_lateness'] = $this->minutesToTime($checkIN_workLateMinutes + $checkOut_workLateMinutes);
                }
                // Sub-case 2: both fingerprints are the same(mean duplicate)
                else {
                    $record['check_in'] = $first->format('H:i:s');
                    $record['check_out'] = null;
                    $record['overtime'] = null;
                    $record['discounts_for_lateness'] = null;
                }

                //return $record;
            }
            // Case B:Two Fingerprints first before or equal 12:00 PM AND second after 12:00 PM
            if ((($first->hour >= 7 || $first->hour < 12) || ($first->hour == 12 && $first->minute == 0)) &&
                ($second->hour > 12 || ($second->hour == 12 && $second->minute > 0))) {

                $record['check_in'] = $first->format('H:i:s');
                // Overtime for early check-in.
                if ($first->lt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                    $overtime += Carbon::createFromFormat('H:i:s', $this->workStart)->diffInMinutes($first);
                }
                    // Late check-in
                    if ($first->gt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                        $workLateMinutes += $first->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workStart));
                    }

                    $record['check_out'] = $second->format('H:i:s');
                    // Overtime for lately check-out.
                    if ($second->gte(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                        $overtime += $second->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workEnd));
                       // $record['overtime'] = $this->minutesToTime($overtime);
                    }// Early leave
                    if ($second->lt(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                        $workLateMinutes += Carbon::createFromFormat('H:i:s', $this->workEnd)->diffInMinutes($second);
                    }

                //// Calculate total discounts for lateness
                //$record['discounts_for_lateness'] = $this->minutesToTime($workLateMinutes);
               // return $record;
            }
        }
        // If we have exactly 3 fingerprints
        elseif ($count == 3) {
            //$hour = $time->hour;
           // $minute = $time->minute;
            $first = $times[0];
            $second = $times[1];
            $third = $times[2];

            // First fingerprint is check-in
            if ($first->hour < 12 ) {
                $record['check_in'] = $first->format('H:i:s');
                // Overtime for early check-in.
                if ($first->lt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                    $overtime += Carbon::createFromFormat('H:i:s', $this->workStart)->diffInMinutes($first);
                }

                // Late check-in
                if ($first->gt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                    $workLateMinutes += $times[0]->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workStart));
                }
            }
            ///But, incase of Second fingerprint there is an two options:
            //1- check if Second fingerprint is break start (break_check_in)

            //if (($hour == 12 && $minute == 0) || ($hour == 12 && $minute <= 30)) {
            if (($second->hour == 11 && $second->minute >= 55) || ($second->hour == 12 && $second->minute <= 30)) {
                $record['break_check_in'] = $times[1]->format('H:i:s');
                // Check for early break (before 12:00 AM)
                if ($times[1]->lt(Carbon::createFromFormat('H:i:s', $this->breakStart))) {
                    $breakLateMinutes += Carbon::createFromFormat('H:i:s', $this->breakStart)
                        ->diffInMinutes($times[1]);
                }
            } //2- check if Second fingerprint is break end (break_check_out)
            elseif (($second->hour == 12 && $second->minute >= 31) || ($second->hour == 13 && $second->minute <= 5)) {
                // Break out slot
                $record['break_check_out'] = $times[1]->format('H:i:s');
                // Check for late break return (after 1:05 PM)
                if ($times[1]->gt(\Carbon\Carbon::createFromFormat('H:i:s', $this->breakEnd))) {
                    $breakLateMinutes += $times[1]->diffInMinutes(\Carbon\Carbon::createFromFormat('H:i:s', $this->breakEnd));
                }
            }

            // Third fingerprint is check-out
            if ($third->hour > 13) {
                $record['check_out'] = $times[2]->format('H:i:s');
                // Overtime for lately check-out.
                if ($times[2]->gte(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                    $overtime += $times[2]->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workEnd));
                   // $record['overtime'] = $this->minutesToTime($overtime);
                }
                // Check for early leave
                if ($times[2]->lt(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                    $workLateMinutes += Carbon::createFromFormat('H:i:s', $this->workEnd)
                        ->diffInMinutes($times[2]);
                }
            }
         }
            // If we have 4 fingerprint or more than 4 fingerprints for specific employee's pin.
            elseif ($count >= 4) {
                $first = $times[0];
                $second = $times[1];
                $third = $times[2];
                $fourth = $times[3];
                $lastIndex = count($times) - 1;
                $last = $times[$lastIndex];

                //$hour = $time->hour;
               // $minute = $time->minute;

                // Determine time slot based on rules
                // Assign check_in, break_check_in, and break_check_out as usual

                // Check-in time (7:00 AM - 12:00 PM)
                if ($first->hour >= 7 || $first->hour < 12) {
                    $record['check_in'] = $times[0]->format('H:i:s');
                    // Overtime for early check-in.
                    if ($first->lt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                        $overtime += Carbon::createFromFormat('H:i:s', $this->workStart)->diffInMinutes($first);
                    }

                    // Late check-in
                    if ($times[0]->gt(Carbon::createFromFormat('H:i:s', $this->workStart))) {
                        $workLateMinutes += $times[0]->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workStart));
                    }
                }

                // Break start time (11:55 AM - 12:30 PM)
                // incase Second fingerprint is break start (break_check_in)
                if (($second->hour == 11 && $second->minute >= 55) || ($second->hour == 12 && $second->minute <= 30)) {
                    $record['break_check_in'] = $times[1]->format('H:i:s');
                    if ($times[1]->lt(Carbon::createFromFormat('H:i:s', $this->breakStart))) {
                        $breakLateMinutes += Carbon::createFromFormat('H:i:s', $this->breakStart)->diffInMinutes($times[1]);
                    }
                }

                // Break end time (12:31 PM - 1:05 PM)
                //3- check if third fingerprint is break end (break_check_out)
                if (($third->hour == 12 && $third->minute >= 31) || ($third->hour == 13 && $third->minute <= 5)) {

                    $record['break_check_out'] = $times[2]->format('H:i:s');
                    if ($times[2]->gt(Carbon::createFromFormat('H:i:s', $this->breakEnd))) {
                        $breakLateMinutes += $times[2]->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->breakEnd));
                    }
                }

                // Afternoon slot (check_out) Determine check_out
                // Check-out time (after 1:00 PM)
                 if ($fourth->hour > 13 || $last->hour > 13) {
                if ($lastIndex > 3 && $last->ne($fourth)) {
                    // Last fingerprint exists and is different from the 4th
                    $record['check_out'] = $last->format('H:i:s');
                    if ($last->gte(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                        $overtime += $last->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workEnd));
                       // $record['overtime'] = $this->minutesToTime($overtime);
                    }
                    if ($last->lt(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                        $workLateMinutes += Carbon::createFromFormat('H:i:s', $this->workEnd)->diffInMinutes($last);
                    }
                } else {
                    // Use 4th fingerprint as check_out
                    $record['check_out'] = $fourth->format('H:i:s');
                    if ($fourth->gte(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                        $overtime += $fourth->diffInMinutes(Carbon::createFromFormat('H:i:s', $this->workEnd));
                        //$record['overtime'] = $this->minutesToTime($overtime);
                    }
                    if ($fourth->lt(Carbon::createFromFormat('H:i:s', $this->workEnd))) {
                        $workLateMinutes += Carbon::createFromFormat('H:i:s', $this->workEnd)->diffInMinutes($fourth);
                    }
                }

              //// Calculate total discounts for lateness
                //$record['discounts_for_lateness'] = $this->minutesToTime($workLateMinutes + $breakLateMinutes);
                // return $record;
            }
          }
       // }
        // Calculate total discounts for lateness
        $totalLateMinutes = $workLateMinutes + $breakLateMinutes;
        $record['discounts_for_lateness'] = $this->minutesToTime($totalLateMinutes);
        $record['overtime'] = $this->minutesToTime($overtime);
        return $record;
    }


    protected function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return sprintf('%d:%02d', $hours, $remainingMinutes);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
//    public function store(Request $request)
//    {
//        //
//    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
//    public function show($id)
//    {
//        return view('urgent::show');
//    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
//    public function edit($id)
//    {
//        return view('urgent::edit');
//    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
//    public function update(Request $request, $id)
//    {
//        //
//    }

    public function calculateOvertime($checkOut)
    {
        if (empty($checkOut)) {
            return '0:00';
        }

        try {
            $checkOutTime = $this->parseTime($checkOut);
            if (!$checkOutTime) {
                return '0:00';
            }

            $endTime = \Carbon\Carbon::createFromTime(17, 0); // 5 PM

            if ($checkOutTime->gt($endTime)) {
                $diff = $checkOutTime->diff($endTime);
                return $diff->h.':'.str_pad($diff->i, 2, '0', STR_PAD_LEFT);
            }

            return '0:00';
        } catch (\Exception $e) {
            \Log::error("Overtime calculation failed: ".$e->getMessage());
            return '0:00';
        }
    }

    public function calculateTotalOvertime($pin = null)
    {
        if (!$pin) {
            return '0:00';
        }

        try {
            // More efficient database query
            $attendances = Attendance::where('pin', $pin)
                ->whereNotNull('overtime')
                ->where('overtime', '!=', '0:00')
                ->where('overtime', '!=', 'لايوجد')
                ->get(['overtime']);

            $totalMinutes = $attendances->sum(function ($attendance) {
                if (empty($attendance->overtime)) {
                    return 0;
                }

                $parts = explode(':', $attendance->overtime);
                if (count($parts) !== 2) {
                    return 0;
                }

                return ((int)$parts[0] * 60) + (int)$parts[1];
            });

            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            return sprintf('%d:%02d', $hours, $minutes);
        } catch (\Exception $e) {
            \Log::error("Total overtime calculation failed: ".$e->getMessage());
            return '0:00';
        }
    }


    public function calculateTotalDiscounts($pin = null)
    {
        if (!$pin) {
            return '0:00';
        }

        try {
            $attendances = Attendance::where('pin', $pin)
                ->whereNotNull('discounts_for_lateness')
                ->where('discounts_for_lateness', '!=', '0:00')
                ->where('discounts_for_lateness', '!=', 'لايوجد')
                ->get(['discounts_for_lateness']);

            $totalMinutes = $attendances->sum(function ($attendance) {
                if (empty($attendance->discounts_for_lateness)) {
                    return 0;
                }

                $parts = explode(':', $attendance->discounts_for_lateness);
                if (count($parts) !== 2) {
                    return 0;
                }

                return ((int)$parts[0] * 60) + (int)$parts[1];
            });

            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            return sprintf('%d:%02d', $hours, $minutes);
        } catch (\Exception $e) {
            \Log::error("Total discounts calculation failed: ".$e->getMessage());
            return '0:00';
        }
    }

    public function calculateGrandTotalOvertime($from = null, $to = null)
    {
        try {
            $query = Attendance::query();

            if ($from && $to) {
                $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
                $toDate = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();
                $query->whereBetween('date', [$fromDate, $toDate]);
            }

            $attendances = $query->whereNotNull('overtime')
                ->where('overtime', '!=', '0:00')
                ->where('overtime', '!=', 'لايوجد')
                ->get(['overtime']);

            $totalMinutes = $attendances->sum(function ($attendance) {
                [$hours, $minutes] = explode(':', $attendance->overtime);
                return ((int)$hours * 60) + (int)$minutes;
            });

            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            return sprintf('%d:%02d', $hours, $minutes);
        } catch (\Exception $e) {
            \Log::error("Grand total overtime calculation failed: ".$e->getMessage());
            return '0:00';
        }
    }

    public function calculateGrandTotalDiscounts($from = null, $to = null)
    {
        try {
            $query = Attendance::query();

            if ($from && $to) {
                $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
                $toDate = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();
                $query->whereBetween('date', [$fromDate, $toDate]);
            }

            $attendances = $query->whereNotNull('discounts_for_lateness')
                ->where('discounts_for_lateness', '!=', '0:00')
                ->where('discounts_for_lateness', '!=', 'لايوجد')
                ->get(['discounts_for_lateness']);

            $totalMinutes = $attendances->sum(function ($attendance) {
                [$hours, $minutes] = explode(':', $attendance->discounts_for_lateness);
                return ((int)$hours * 60) + (int)$minutes;
            });

            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            return sprintf('%d:%02d', $hours, $minutes);
        } catch (\Exception $e) {
            \Log::error("Grand total discounts calculation failed: ".$e->getMessage());
            return '0:00';
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new AttendanceImport33(), $request->file('file'));

        return back()->with('success', 'Attendance22 data imported successfully.');
    }

    public function export(Request $request)
    {
//        $pin = $request->query('pin', null);
//        return Excel::download(new AttendanceExport33($pin), 'attendance.xlsx');
        $pin = $request->query('pin', null);
        $from = $request->query('from_date');
        $to = $request->query('to_date');

        return Excel::download(new AttendanceExport33($pin, $from, $to), 'attendance.xlsx');
    }

    public function pinSummary(Request $request)
    {
        $pageTitle = "PIN Summary";
        $searchPin = $request->query('pin', '');
        $from = $request->query('from_date');
        $to   = $request->query('to_date');

        if ($request->ajax()) {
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

            // this check of using a built-in DataTable search text box.
            if ($request->has('search') && $request->search['value']) {
                $query->where('pin', 'like', '%' . $request->search['value'] . '%');
            }

            if ($searchPin) {
                $query->where('pin', $searchPin);
            }

            if ($from && $to) {
                $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
                $toDate   = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();
                $query->whereBetween('date', [$fromDate, $toDate]);
            }

            return DataTables::of($query)
                ->addColumn('total_overtime', function($row) {
                    $hours = floor($row->total_overtime_minutes / 60);
                    $minutes = $row->total_overtime_minutes % 60;
                    return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
                })
                ->addColumn('total_discounts', function($row) {
                    $hours = floor($row->total_discounts_minutes / 60);
                    $minutes = $row->total_discounts_minutes % 60;
                    return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
                })
                ->rawColumns([])
                ->addIndexColumn()
                ->make(true);
        }

        return view('urgent::attend.pinTable-summary', compact('pageTitle', 'searchPin', 'from', 'to'));
    }

//    public function exportPinSummary(Request $request)
//    {
//        $pin = $request->query('pin', null);
//        return Excel::download(new PinSummaryExport33($pin), 'pin_summary.xlsx');
//    }
    public function exportPinSummary(Request $request)
    {
        $pin  = $request->query('pin');
        $from = $request->query('from_date');
        $to   = $request->query('to_date');

        return Excel::download(new PinSummaryExport33($pin, $from, $to), 'pin_summary.xlsx');
    }

    public function exportPinSummary2(Request $request)
    {
        $pin = $request->query('pin');
        $from = $request->query('from_date');
        $to   = $request->query('to_date');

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

        if ($pin) {
            $query->where('pin', $pin);
        }

        if ($from && $to) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
            $toDate   = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $pin = $query->get();

        return Excel::download(new PinSummaryExport33($pin, $from, $to), 'pin_summary.xlsx');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
//    public function destroy($id)
//    {
//        //
//    }

}
