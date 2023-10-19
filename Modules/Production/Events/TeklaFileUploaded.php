<?php

namespace Modules\Production\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TeklaFileUploaded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $teklaFile;

    public function __construct($teklaFile)
    {
        $this->teklaFile = $teklaFile;
    }
}
