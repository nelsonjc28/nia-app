<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InstructorEvaluatedActivity extends Notification
{
    use Queueable;

    protected $evaluationStatus;
    protected $comment;
    protected $activityName;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($evaluationStatus = null, $comment = null, $activityName = null)
    {
        $this->evaluationStatus = $evaluationStatus;
        $this->comment = $comment;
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
            ->line('Hola!, tu actividad acaba de ser evaluada');

        if ($this->activityName) {
            $message->line("Actividad: {$this->activityName}");
        }

        if ($this->evaluationStatus) {
            $statusText = $this->evaluationStatus == 1 ? 'APROBADA' : 'RECHAZADA';
            $message->line("Estado: {$statusText}");
        }

        if ($this->comment) {
            $message->line("Comentario del instructor: {$this->comment}");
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
            'evaluation_status' => $this->evaluationStatus,
            'comment' => $this->comment,
            'activity_name' => $this->activityName,
        ];
    }
}
