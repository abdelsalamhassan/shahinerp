<?php

namespace Modules\Einvoice\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class InvoiceIssued extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($invoiceData)
    {
        $this->invoice = $invoiceData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('einvoice::mails.invoiceIssued')
            ->attachFromStorage($this->invoice->pdf_path, 'invoice.pdf', [
                'mime' => 'application/pdf'
            ]);
    }
}
