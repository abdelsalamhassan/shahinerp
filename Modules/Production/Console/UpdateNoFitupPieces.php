<?php

namespace Modules\Production\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\Status;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class UpdateNoFitupPieces extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Pieces:UpdateNoFitup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update pieces data with no fitup to pass welding phase';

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
        $builder = Piece::with('mark')->whereHas('mark', function ($q) {
            $q->where('is_fitup', false);
        })->where([
            ['status_id', '=', 3],
        ]);
        $bar = $this->output->createProgressBar($builder->count());
        $this->info("Start updating pieces statuses");
        $bar->start();
        DB::beginTransaction();
        try {
            $counter = 0;
            $builder->chunkById(100,function($pieces)use($bar,&$counter){
                foreach ($pieces as $piece) {
                    if ($piece->mark->is_galvanized) {
                        $piece->status_id = 4;//Galvanization
                    } else if ($piece->mark->is_painted) {
                        $piece->status_id = 5;//Painting
                    } else {
                        $piece->status_id = 6;//Packing
                    }
                    $piece->save();
                    $bar->advance();
                    $counter++;
                }
            });
            DB::commit();
            $this->info('');
            $this->info("Success: Total ({$counter}) pieces status have been updated");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to update pieces statuses');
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
