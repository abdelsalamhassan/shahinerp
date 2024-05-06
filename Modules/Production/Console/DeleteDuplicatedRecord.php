<?php

namespace Modules\Production\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class DeleteDuplicatedRecord extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'Duplicated:Remove';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove Duplicated Record In Production Tables( piece_logs , foremen_logs and qc_logs ).';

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
//        $this->updateQcLogs();
//         $this->updateForemenLogs();
//         $this->updatePieceLogs();
         $this->updatePreparationPart();
    }

    protected function updateQcLogs()
    {
        $duplicatedCount = DB::table('qc_logs')
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MIN(id)'))
                    ->from('qc_logs')
                    ->groupBy('item_id', 'status', 'qc_by_id', 'created_at')
                    ->havingRaw('COUNT(*) > 1');
            })
            ->whereNull('deleted_at')
            ->count();
//     dd($duplicatedCount);
        $bar = $this->output->createProgressBar($duplicatedCount);
        $this->info("Start updating QC logs");
        $bar->start();
        DB::beginTransaction();
        try {
            // Qc Logs Update
            DB::table('qc_logs AS t1')
                ->joinSub(function ($query) {
                    $query->select(DB::raw('MIN(id) AS id'))
                        ->from('qc_logs')
                        ->whereNull('deleted_at')
                        ->groupBy('item_id', 'status', 'qc_by_id', 'created_at')
                        ->havingRaw('COUNT(*) > 1');
                }, 't2', function ($join) {
                    $join->on('t1.id', '=', 't2.id');
                })
                ->whereNull('t1.deleted_at')
                ->update(['t1.deleted_at' => now()]);

            $bar->advance();
            DB::commit();
            $this->info('');
            $this->info("Success: Total QC logs have been updated of {$duplicatedCount}");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to update QC logs');
        } finally {
            $bar->finish();
        }
    }

    protected function updateForemenLogs()
    {
        $duplicatedCount = DB::table('foremen_logs')
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MIN(id)'))
                    ->from('foremen_logs')
                    ->groupBy('item_id', 'status', 'foremen_id', 'created_at')
                    ->havingRaw('COUNT(*) > 1');
            })
            ->whereNull('deleted_at')
            ->count();
//        dd($duplicatedCount);
        $bar = $this->output->createProgressBar($duplicatedCount);
        $this->info("Start updating Foremen logs");
        $bar->start();
        DB::beginTransaction();
        try {
            // Foremen Logs Update
            DB::table('foremen_logs AS t1')
                ->joinSub(function ($query) {
                    $query->select(DB::raw('MIN(id) AS id'))
                        ->from('foremen_logs')
                        ->whereNull('deleted_at')
                        ->groupBy('item_id', 'status', 'foremen_id', 'created_at')
                        ->havingRaw('COUNT(*) > 1');
                }, 't2', function ($join) {
                    $join->on('t1.id', '=', 't2.id');
                })
                ->whereNull('t1.deleted_at')
                ->update(['t1.deleted_at' => now()]);

            $bar->advance();
            DB::commit();
            $this->info('');
            $this->info("Success: Total Foremen logs have been updated of {$duplicatedCount}");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to update Foremen logs');
        } finally {
            $bar->finish();
        }
    }

    protected function updatePieceLogs()
    {
        $duplicatedCount = DB::table('piece_logs')
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MIN(id)'))
                    ->from('piece_logs')
                    ->groupBy('action_date', 'loggable_id', 'action_type', 'user_id')
                    ->havingRaw('COUNT(*) > 1');
            })
            ->whereNull('deleted_at')
            ->count();
        $bar = $this->output->createProgressBar($duplicatedCount);
        $this->info("Start updating Piece logs");
        $bar->start();
        DB::beginTransaction();
        try {
            // Piece Logs Update
            DB::table('piece_logs AS t1')
                ->joinSub(function ($query) {
                    $query->select(DB::raw('MIN(id) AS id'))
                        ->from('piece_logs')
                        ->whereNull('deleted_at')
                        ->groupBy('action_date', 'loggable_id', 'action_type', 'user_id')
                        ->havingRaw('COUNT(*) > 1');
                }, 't2', function ($join) {
                    $join->on('t1.id', '=', 't2.id');
                })
                ->whereNull('t1.deleted_at')
                ->update(['t1.deleted_at' => now()]);

            $bar->advance();
            DB::commit();
            $this->info('');
            $this->info("Success: Total Piece logs have been updated of {$duplicatedCount}");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to update Piece logs');
        } finally {
            $bar->finish();
        }
    }

    protected function updatePreparationPart()
    {
        $duplicatedCount = DB::table('prepared_parts')
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MIN(id)'))
                    ->from('prepared_parts')
                    ->groupBy('job_id', 'part_id', 'quantity', 'created_at')
                    ->havingRaw('COUNT(*) > 1');
            })
            ->whereNull('deleted_at')
            ->count();
        $bar = $this->output->createProgressBar($duplicatedCount);
        $this->info("Start updating prepared parts");
        $bar->start();
        DB::beginTransaction();
        try {
            DB::table('prepared_parts AS t1')
                ->joinSub(function ($query) {
                    $query->select(DB::raw('MIN(id) AS id'))
                        ->from('prepared_parts')
                        ->whereNull('deleted_at')
                        ->groupBy('job_id', 'part_id', 'quantity', 'created_at')
                        ->havingRaw('COUNT(*) > 1');
                }, 't2', function ($join) {
                    $join->on('t1.id', '=', 't2.id');
                })
                ->whereNull('t1.deleted_at')
                ->update(['t1.deleted_at' => now()]);

            $bar->advance();
            DB::commit();
            $this->info('');
            $this->info("Success: Total part have been updated of {$duplicatedCount}");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to update part');
        } finally {
            $bar->finish();
        }
    }


}
