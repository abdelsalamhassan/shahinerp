<?php

namespace Modules\Production\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class UpdatePiecesMarkRevision extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'Pieces:UpdatePiecesMarkRevision';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Pieces Mark Revision After Add Revision Column In piece_marks table.';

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
        $this->info('Updating piece_marks table revision column...');
        $counter = 0;
        $total = PieceMark::count();
        $bar = $this->output->createProgressBar($total);

        $this->info("Start updating piece marks statuses");
        $bar->start();
        DB::beginTransaction();
        try {
            PieceMark::with('pieces')->chunkById(100,function($marks)use($bar,&$counter){
                foreach ($marks as $mark) {
                    $revision = $mark->pieces->max('revision');
                    $mark->revision = $revision;
                    $mark->save();
                    $mark->pieces()->update(['revision'=>$revision]);
                    $counter++;
                    $bar->advance();
                }
            });
            DB::commit();
            $this->info('');
            $this->info("Success: Total ({$counter}) pieces marks revision have been updated");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred while updating the piece_marks table revision column.');
            $this->error($e->getMessage());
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
