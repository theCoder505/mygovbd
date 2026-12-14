<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait ManagesNotifications
{
    protected function renderNotificationsIndex(Request $request, string $view)
    {
        $filter = $request->input('filter', 'all');
        $search = trim((string) $request->input('search'));

        $user = auth()->user();

        $notifications = $user->notifications()
            ->when($filter === 'unread', fn ($q) => $q->whereNull('read_at'))
            ->when($filter === 'read', fn ($q) => $q->whereNotNull('read_at'))
            ->when($search !== '', fn ($q) => $q->where('data', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalCount = $user->notifications()->count();
        $unreadCount = $user->unreadNotifications()->count();
        $readCount = max(0, $totalCount - $unreadCount);

        return view($view, compact(
            'notifications',
            'filter',
            'search',
            'totalCount',
            'unreadCount',
            'readCount'
        ));
    }

    protected function markNotificationAsRead(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return back()->with('success', 'Notification marked as read.');
    }

    protected function markAllNotificationsAsRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    protected function destroyNotification(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notification removed.');
    }

    protected function bulkDestroyNotifications(Request $request)
    {
        $user = auth()->user();

        if ($request->input('delete_scope') === 'all') {
            $deleted = $user->notifications()->delete();

            return back()->with('success', "Deleted {$deleted} notification(s).");
        }

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ], [
            'ids.required' => 'Please select at least one notification to delete.',
            'ids.min' => 'Please select at least one notification to delete.',
        ]);

        $deleted = $user->notifications()->whereIn('id', $validated['ids'])->delete();

        return back()->with('success', "Deleted {$deleted} selected notification(s).");
    }
}
