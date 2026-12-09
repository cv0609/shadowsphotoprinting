<?php
namespace App\Mail\Order;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MakeOrder extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $ordersMail = config('mail.orders_address') ?: env('ORDERS_MAIL');
        $mail = $this->from(env('APP_MAIL'))
            ->subject('Your ShadowsPhotoPrinting Order Confirmation.')
            ->view('mail.order.make-order')
            ->with('order', $this->order);

        if (!empty($ordersMail)) {
            $mail->replyTo($ordersMail);
        }

        return $mail;
    }
}




?>
