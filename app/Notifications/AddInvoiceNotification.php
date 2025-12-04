<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class AddInvoiceNotification extends Notification
{
    use Queueable;
    private $invoice_id;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($invoice_id)
    {
        return $this->invoice_id = $invoice_id;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['broadcast', 'database'];
    }

    // public function toMail()
    // {
    //     return (new MailMessage)
    //                 ->subject('this invoice')
    //                 ->from('z@z.com', 'invoice')
    //                 ->line('The introduction to the notification.')
    //                 ->action('Notification Action', url("http://127.0.0.1:8000/invoices/$this->invoice_id"))
    //                 ->line('Thank you for using our application!');
    // }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "تم اضافة فاتورة جديدة بواسطة ". Auth::user()->name,
            'url'     => url('invoices/'. $this->invoice_id),
            
        ];
    }
    
    public function toBroadcast($notifiable) 
    {
        return [
            'message' => "تم اضافة فاتورة جديدة بواسطة ". Auth::user()->name,
            'url'     => url('invoices/'. $this->invoice_id),
            'notification_id' => $this->invoice_id, 
            
            
        ];
    }

    public function toArray()
    {
        return [

        ];
    }
    public function broadcastType()
    {
        return 'newNotification';
    }
}
