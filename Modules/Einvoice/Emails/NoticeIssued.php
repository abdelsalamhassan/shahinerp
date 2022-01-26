<?php

namespace Modules\Einvoice\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NoticeIssued extends Mailable
{
    use Queueable, SerializesModels;

    public $notice;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($noticeData)
    {
        $this->notice = $noticeData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('einvoice::mails.noticeIssued')
            ->attachFromStorage($this->notice->pdf_path, 'notice.pdf', [
                'mime' => 'application/pdf'
            ]);
    }
}
