<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $orderNumber;
    public $status;
    public $remarks;
    public $customerName;
    public $orderItems;
    public $landingData;
    public $shippingCarrier;
    public $shippingCharge; // ✅ Added shipping charge

    public function __construct(
        $orderNumber,
        $status,
        $remarks,
        $customerName,
        $orderItems,
        $landingData,
        $shippingCarrier,
        $shippingCharge = 0 // ✅ Default 0
    ) {
        $this->orderNumber = $orderNumber;
        $this->status = $status;
        $this->remarks = $remarks;
        $this->customerName = $customerName;
        $this->orderItems = $orderItems;
        $this->landingData = $landingData;
        $this->shippingCarrier = $shippingCarrier;
        $this->shippingCharge = $shippingCharge; // ✅ assign
    }

    public function build()
    {
        $subject = ucfirst($this->status) . " Notification for Order #" . $this->orderNumber;

        return $this->view('frontend.emails_format.order_status')
                    ->subject($subject)
                    ->with([
                        'orderNumber' => $this->orderNumber,
                        'status' => $this->status,
                        'remarks' => $this->remarks,
                        'customerName' => $this->customerName,
                        'orderItems' => $this->orderItems,
                        'landingData' => $this->landingData,
                        'shippingCarrier' => $this->shippingCarrier,
                        'shippingCharge' => $this->shippingCharge, // ✅ send to blade
                    ]);
    }
}
