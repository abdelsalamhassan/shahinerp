<?php

namespace Modules\Production\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\MarkPart;
use Modules\Production\Entities\PiecePart;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RestoreIssuedPartsForDeletedPieces extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'PreparedParts:Restore';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore prepared parts for removed pieces in revisions after preparation is completed';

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
        $builder = PiecePart::with('preparedPart')->whereHas('piece',function ($q){
            $q->onlyTrashed();
        });

//        $builder = MarkPart::onlyTrashed();

        $count = $builder->count();
        $bar = $this->output->createProgressBar($count);
        $this->info("Start restore prepared parts");
        $bar->start();
        DB::beginTransaction();
        try {
            $builder->chunkById(100,function($mark_parts)use($bar){
                foreach ($mark_parts as $piece_part) {
                    $piece_part->preparedPart->remaining+=1;
                    $piece_part->preparedPart->save();
                    $piece_part->delete();
                    $bar->advance();

//                    foreach ($mark_parts as $mark_part) {
//                        $pieceParts = PiecePart::with('preparedPart')->whereHas('piece', function ($q) use ($mark_part) {
//                            $q->where('mark_id', $mark_part->mark_id);
//                        })->get();
//                        foreach ($pieceParts as $piecePart) {
//                            $piecePart->preparedPart->remaining +=1;
//                            $piecePart->preparedPart->save();
//                            $piecePart->delete();
//                        }
                    $bar->advance();
                }
            });
            DB::commit();
            $this->info('');
            $this->info("Success: Total ({$count}) of prepared parts have been restored");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->error('Failed to restore prepared parts');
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
