<?php

namespace App\Notifications;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProcurementRequisitionOnHold extends Notification implements ShouldQueue
{
    use Queueable;

    public $user;

    private $procurement_requisition;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($procurement_requisition)
    {
        $this->procurement_requisition = $procurement_requisition;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'prn',
            'id' => $this->procurement_requisition->id,
            'url' => 'onhold-prn-items',
            'title' => 'New Procurement Requisition On Hold!',
            'msg' => 'Please Process This Requisition As Soon As Possible.',
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'data' => 'This is my first notification'
        ];
    }
}
