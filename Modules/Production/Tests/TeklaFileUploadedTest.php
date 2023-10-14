<?php

namespace Modules\Production\Tests;

use Modules\Production\Events\TeklaFileUploaded;
use Modules\Production\Listeners\TeklaFileUploadedListener;
use Modules\Production\Entities\TeklaFile;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TeklaFileUploadedTest extends TestCase
{
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function testTeklaFileUploadedListenerIsCalled()
    {
        // Create a new Tekla file
        $teklaFile = factory(TeklaFile::class)->create();

        // Dispatch the TeklaFileUploaded event
        event(new TeklaFileUploaded($teklaFile));

        // Assert that the TeklaFileUploadedListener was called
        $this->assertTrue(TeklaFileUploadedListener::wasCalled());
    }
}
