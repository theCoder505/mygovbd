<?php

namespace App\Notifications;

use App\Models\ServiceSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ServiceSubmission $submission
    ) {
        $this->submission->loadMissing(['service', 'user']);
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $service = $this->submission->service;
        $applicant = $this->submission->user;
        $applicantName = $applicant?->name ?? 'A user';
        $serviceName = $service?->name ?? 'Service';

        return [
            'service_id' => $this->submission->service_id,
            'service_name' => $serviceName,
            'service_slug' => $service?->slug,
            'service_icon_path' => $service?->icon_path,
            'service_icon_class' => $service?->resolvedIconClass(),
            'submission_id' => $this->submission->id,
            'user_id' => $this->submission->user_id,
            'applicant_name' => $applicantName,
            'message' => "{$applicantName} submitted an application for {$serviceName}.",
        ];
    }
}
