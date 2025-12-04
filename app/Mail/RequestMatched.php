<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestMatched extends Mailable
{
    use Queueable, SerializesModels;

    public $request;
    public $donation;
    public $deliveryTimeframe;

    public function __construct($request, $donation, $deliveryTimeframe = null)
    {
        $this->request = $request;
        $this->donation = $donation;
        $this->deliveryTimeframe = $deliveryTimeframe;
    }

    public function build()
    {
        return $this->subject('Your Request Has Been Matched!')
                    ->view('emails.request-matched')
                    ->with([
                        'request' => $this->request,
                        'donation' => $this->donation,
                        'deliveryTimeframe' => $this->deliveryTimeframe
                    ]);
    }
}