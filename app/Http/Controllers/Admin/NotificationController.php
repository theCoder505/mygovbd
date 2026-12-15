<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesNotifications;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceSubmission;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ManagesNotifications;

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && (int) auth()->user()->role === 1, 403, 'Unauthorized');
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        return $this->renderNotificationsIndex($request, 'admin.notifications.index');
    }

    public function visit(string $id)
    {
        $this->ensureAdmin();

        $notification = auth()->user()->notifications()->findOrFail($id);

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $data = $notification->data ?? [];
        $serviceId = $data['service_id'] ?? null;
        $submissionId = $data['submission_id'] ?? null;

        if ($serviceId && $submissionId && ServiceSubmission::where('id', $submissionId)->where('service_id', $serviceId)->exists()) {
            return redirect()->route('admin.services.submissions.show', [$serviceId, $submissionId]);
        }

        if ($serviceId && Service::where('id', $serviceId)->exists()) {
            return redirect()
                ->route('admin.services.submissions', $serviceId)
                ->with('error', 'This submission no longer exists.');
        }

        return redirect()
            ->route('admin.service-groups.index')
            ->with('error', 'This service or submission no longer exists.');
    }

    public function markAsRead(string $id)
    {
        $this->ensureAdmin();

        return $this->markNotificationAsRead($id);
    }

    public function markAllAsRead()
    {
        $this->ensureAdmin();

        return $this->markAllNotificationsAsRead();
    }

    public function destroy(string $id)
    {
        $this->ensureAdmin();

        return $this->destroyNotification($id);
    }

    public function bulkDestroy(Request $request)
    {
        $this->ensureAdmin();

        return $this->bulkDestroyNotifications($request);
    }
}
