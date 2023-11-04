<?php

namespace Modules\Production\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class UpdatePiecesBarcodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Pieces:UpdateBarcode';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Pieces Barcodes To New Format';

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

        $bar = $this->output->createProgressBar(Piece::count());
        $this->info("Start Updating Barcodes");
        $bar->start();
        DB::beginTransaction();
        try {
            PieceMark::with('building.zone.job.contract','pieces')->chunk(100,function($pieceMarks)use($bar){
                foreach ($pieceMarks as $mark) {
                    $counter = 1;
//                    $count = $mark->pieces->count();
                    foreach ($mark->pieces as $piece) {
                        $piece->barcode = str_replace(' ', '', $mark->building->zone->job->contract->Name) .
                            '-' . str_replace(' ', '', $mark->building->zone->name) .
                            '-' . str_replace(' ', '', $mark->name) .
                            '-' . ($counter) /*. '(' . $count . ')'*/;
                        $piece->save();
                        $counter++;
                        $bar->advance();
                    }
                }
            });
            DB::commit();
            $this->info('');
            $this->info('Success: All Barcodes have been updated');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed To Update');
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
