<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $statusLabel;

    public function __construct(Order $order, string $statusLabel)
    {
        $this->order = $order;
        $this->statusLabel = $statusLabel;
    }

    public function build()
    {
        return $this->subject('به‌روزرسانی وضعیت سفارش ' . $this->order->order_number)
                    ->view('emails.order-status');
    }
}