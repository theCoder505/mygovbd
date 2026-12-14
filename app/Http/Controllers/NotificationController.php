<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesNotifications;
use App\Models\Service;
use App\Models\ServiceSubmission;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ManagesNotifications;

    public function index(Request $request)
    {
        if ((int) auth()->user()->role === 1) {
            return redirect()->route('admin.notifications.index');
        }

        return $this->renderNotificationsIndex($request, 'notifications.index');
    }

    public function visit(string $id)
    {
        if ((int) auth()->user()->role === 1) {
            return redirect()->route('admin.notifications.visit', $id);
        }

        $notification = auth()->user()->notifications()->findOrFail($id);

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $data = $notification->data ?? [];
        $serviceId = $data['service_id'] ?? null;
        $submissionId = $data['submission_id'] ?? null;

        $service = $serviceId ? Service::find($serviceId) : null;
        $submission = ($service && $submissionId)
            ? ServiceSubmission::where('id', $submissionId)
                ->where('service_id', $service->id)
                ->where('user_id', auth()->id())
                ->first()
            : null;

        if ($service && $submission) {
            return redirect()->route('services.submissions.show', [$service->slug, $submission->id]);
        }

        if ($service) {
            return redirect()
                ->route('services.show', $service->slug)
                ->with('error', 'This submission no longer exists.');
        }

        return redirect()
            ->route('notifications.index')
            ->with('error', 'This service or submission no longer exists.');
    }

    public function markAsRead(string $id)
    {
        return $this->markNotificationAsRead($id);
    }

    public function markAllAsRead()
    {
        return $this->markAllNotificationsAsRead();
    }

    public function destroy(string $id)
    {
        return $this->destroyNotification($id);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->bulkDestroyNotifications($request);
    }
}
