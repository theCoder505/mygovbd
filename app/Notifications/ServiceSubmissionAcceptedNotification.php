<?php

namespace App\Notifications;

use App\Models\ServiceSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceSubmissionAcceptedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ServiceSubmission $submission
    ) {
        $this->submission->loadMissing(['service']);
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $service = $this->submission->service;
        $serviceName = $service?->name ?? 'Service';
        $status = (string) $this->submission->status;

        $message = match ($status) {
            'Completed' => "Your application for {$serviceName} has been accepted.",
            'Rejected' => "Your application for {$serviceName} has been rejected.",
            'Cancelled' => "Your application for {$serviceName} has been cancelled.",
            'In Review' => "Your application for {$serviceName} is in review.",
            default => "Your application for {$serviceName} status updated to {$status}.",
        };

        return [
            'service_id' => $this->submission->service_id,
            'service_name' => $serviceName,
            'service_slug' => $service?->slug,
            'service_icon_path' => $service?->icon_path,
            'service_icon_class' => $service?->resolvedIconClass(),
            'submission_id' => $this->submission->id,
            'status' => $status,
            'message' => $message,
        ];
    }
}
