<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    public $orderNumber;
    public $remarks;
    public $orderItems;
    public $customerName;
    public $landingData;

    /**
     * Create a new message instance.
     */
    public function __construct($orderNumber, $remarks, $orderItems, $customerName, $landingData)
    {
        $this->orderNumber  = $orderNumber;
        $this->remarks      = $remarks;
        $this->orderItems   = $orderItems;
        $this->customerName = $customerName;
        $this->landingData  = $landingData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->view('frontend.emails_format.order_cancelled')
                    ->subject('Cancellation of Order - ' . $this->orderNumber)
                    ->with([
                        'remarks'      => $this->remarks,
                        'orderItems'   => $this->orderItems,
                        'customerName' => $this->customerName,
                        'landingData'  => $this->landingData,
                    ]);
    }
}
