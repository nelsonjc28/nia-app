<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAnsweredActivity extends Notification
{
    use Queueable;

    protected $studentName;
    protected $activityName;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($studentName = null, $activityName = null)
    {
        $this->studentName = $studentName;
        $this->activityName = $activityName;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->line('Hola!, un estudiante acaba de responder a una actividad');

        if ($this->studentName) {
            $message->line("Estudiante: {$this->studentName}");
        }

        if ($this->activityName) {
            $message->line("Actividad: {$this->activityName}");
        }

        return $message
            ->action('Ir a la pagina', url('/'))
            ->line('Gracias por usar nuestra aplicación!');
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
            'student_name' => $this->studentName,
            'activity_name' => $this->activityName,
        ];
    }
}
