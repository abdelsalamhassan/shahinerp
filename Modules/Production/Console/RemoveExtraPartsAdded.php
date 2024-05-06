<?php

namespace Modules\Production\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\PreparedPart;

class RemoveExtraPartsAdded extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ExtraPreparedParts:Remove';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove Extra Parts Added In Preparation';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $totalPartsNeeded = DB::table('piece_marks')
            ->selectRaw('SUM(mark_parts.quantity * COALESCE(piece_counts.piece_count, 0)) AS total_parts_needed')
            ->join('buildings', 'piece_marks.building_id', '=', 'buildings.id')
            ->join('zones', 'buildings.zone_id', '=', 'zones.id')
            ->join('jobs', 'zones.job_id', '=', 'jobs.id')
            ->leftJoin(DB::raw('(SELECT mark_id, COUNT(*) as piece_count FROM pieces WHERE deleted_at IS NULL AND status_id > 1 GROUP BY mark_id) as piece_counts'), 'piece_marks.id', '=', 'piece_counts.mark_id')
            ->leftJoin('mark_parts', 'piece_marks.id', '=', 'mark_parts.mark_id')
            ->whereNull('mark_parts.deleted_at')
            ->whereNull('piece_marks.deleted_at')
            ->whereNull('buildings.deleted_at')
            ->whereNull('zones.deleted_at')
            ->whereNull('jobs.deleted_at')
            ->where('jobs.id', 5)
            ->value('total_parts_needed');

        $totalCompletedParts = PreparedPart::where('job_id', 5)->sum('quantity');

           $preparedParts = PreparedPart::where('job_id', 5)->whereNull('deleted_at')->where('remaining' ,'>',0)->get();
           dd($totalCompletedParts ,$totalPartsNeeded);


        $count = $preparedParts->count();
        $bar = $this->output->createProgressBar($count);
        $this->info("Start Remove prepared parts");
        $bar->start();
        DB::beginTransaction();
        try {
            if ($totalCompletedParts > $totalPartsNeeded) {

                foreach ($preparedParts as $part) {
                        $part->quantity -= $part->remaining;
                        $part->remaining = 0;
                        $part->save();
                }
            }
            DB::commit();
            $this->info('');
            $this->info("Success: Total ({$count}) of prepared parts have been removed");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to remove prepared parts');
        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
//            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
//            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
