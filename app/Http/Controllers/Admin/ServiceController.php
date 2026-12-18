<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceField;
use App\Models\ServiceGroup;
use App\Models\ServiceSubmission;
use App\Notifications\ServiceSubmissionAcceptedNotification;
use App\Notifications\ServiceSubmittedNotification;
use App\Services\ServiceSubmissionPdfGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && (int) auth()->user()->role === 1, 403, 'Unauthorized');
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('admin.services.create', [
            'fieldTypes' => ServiceField::TYPES,
            'fileTypeSpecs' => ServiceField::FILE_TYPE_SPECS,
            'serviceGroups' => Schema::hasTable('service_groups') ? ServiceGroup::ordered()->get() : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $this->validateServicePayload($request);
        $uploadedIconPath = null;
        $uploadedFieldImages = [];

        try {
            if ($request->hasFile('icon')) {
                $uploadedIconPath = $request->file('icon')->store('services/icons', 'public');
            }

            $service = DB::transaction(function () use ($request, $validated, $uploadedIconPath, &$uploadedFieldImages) {
                $serviceGroupId = $this->resolveServiceGroupId($validated);

                $attributes = [
                    'service_group_id' => $serviceGroupId,
                    'name' => $validated['name'],
                    'slug' => Service::generateUniqueSlug($validated['name']),
                    'tagline' => $validated['tagline'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'notification' => $validated['notification'] ?? null,
                    'icon_path' => $uploadedIconPath,
                    'price' => $validated['price'],
                    'is_active' => $validated['is_active'],
                    'sort_order' => ((int) Service::max('sort_order')) + 1,
                    'created_by' => auth()->id(),
                ];

                if (Schema::hasColumn('services', 'information')) {
                    $infoText = isset($validated['information']) ? trim((string) $validated['information']) : '';
                    $attributes['information'] = $infoText !== '' ? $validated['information'] : null;
                }

                if (Schema::hasColumn('services', 'icon_class')) {
                    $attributes['icon_class'] = normalize_fa_icon_class(
                        $validated['icon_class'] ?? null,
                        Service::DEFAULT_ICON_CLASS
                    );
                }

                $service = Service::create($attributes);

                $oldFieldImages = [];
                $this->syncFields($service, $request, $validated['fields'], $uploadedFieldImages, $oldFieldImages);

                return $service;
            });

            $targetRoute = $service->service_group_id
                ? route('admin.service-groups.show', $service->service_group_id)
                : route('admin.service-groups.ungrouped');

            return redirect($targetRoute)
                ->with('success', "Service \"{$service->name}\" created successfully.");
        } catch (\Throwable $e) {
            if ($uploadedIconPath && Storage::disk('public')->exists($uploadedIconPath)) {
                Storage::disk('public')->delete($uploadedIconPath);
            }
            foreach ($uploadedFieldImages as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            throw $e;
        }
    }

    public function edit(Service $service)
    {
        $this->ensureAdmin();
        $service->load('fields');

        return view('admin.services.edit', [
            'service' => $service,
            'fieldTypes' => ServiceField::TYPES,
            'fileTypeSpecs' => ServiceField::FILE_TYPE_SPECS,
            'serviceGroups' => Schema::hasTable('service_groups') ? ServiceGroup::ordered()->get() : collect(),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $validated = $this->validateServicePayload($request);
        $newIconPath = null;
        $oldIconToDelete = null;
        $uploadedFieldImages = [];
        $oldFieldImagesToDelete = [];

        try {
            if ($request->hasFile('icon')) {
                $newIconPath = $request->file('icon')->store('services/icons', 'public');
                $oldIconToDelete = $service->icon_path;
            } elseif ($request->boolean('remove_icon') && $service->icon_path) {
                $oldIconToDelete = $service->icon_path;
            }

            DB::transaction(function () use ($service, $validated, $newIconPath, $request, &$uploadedFieldImages, &$oldFieldImagesToDelete) {
                $iconPath = $service->icon_path;
                if ($newIconPath !== null) {
                    $iconPath = $newIconPath;
                } elseif ($request->boolean('remove_icon')) {
                    $iconPath = null;
                }

                $serviceGroupId = $this->resolveServiceGroupId($validated);

                $updateAttributes = [
                    'service_group_id' => $serviceGroupId,
                    'name' => $validated['name'],
                    'slug' => Service::generateUniqueSlug($validated['name'], $service->id),
                    'tagline' => $validated['tagline'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'notification' => $validated['notification'] ?? null,
                    'icon_path' => $iconPath,
                    'price' => $validated['price'],
                    'is_active' => $validated['is_active'],
                ];

                if (Schema::hasColumn('services', 'information')) {
                    $infoText = isset($validated['information']) ? trim((string) $validated['information']) : '';
                    $updateAttributes['information'] = $infoText !== '' ? $validated['information'] : null;
                }

                if (Schema::hasColumn('services', 'icon_class')) {
                    $updateAttributes['icon_class'] = normalize_fa_icon_class(
                        $validated['icon_class'] ?? $service->icon_class,
                        Service::DEFAULT_ICON_CLASS
                    );
                }

                $service->update($updateAttributes);

                $this->syncFields($service, $request, $validated['fields'], $uploadedFieldImages, $oldFieldImagesToDelete);
            });

            if ($oldIconToDelete && Storage::disk('public')->exists($oldIconToDelete)) {
                Storage::disk('public')->delete($oldIconToDelete);
            }
            foreach (array_unique(array_filter($oldFieldImagesToDelete)) as $oldImgPath) {
                if (Storage::disk('public')->exists($oldImgPath)) {
                    Storage::disk('public')->delete($oldImgPath);
                }
            }

            $editParams = [$service->id];
            if ($request->input('return_to') === 'group') {
                $editParams['return_to'] = 'group';
            }

            return redirect()
                ->route('admin.services.edit', $editParams)
                ->with('success', "Service \"{$service->name}\" updated successfully.");
        } catch (\Throwable $e) {
            if ($newIconPath && Storage::disk('public')->exists($newIconPath)) {
                Storage::disk('public')->delete($newIconPath);
            }
            foreach ($uploadedFieldImages as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            throw $e;
        }
    }

    public function toggleStatus(Service $service)
    {
        $this->ensureAdmin();

        $service->update(['is_active' => ! $service->is_active]);
        $state = $service->is_active ? 'enabled' : 'disabled';

        return back()->with('success', "Service \"{$service->name}\" has been {$state}.");
    }

    public function updateName(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = trim($data['name']);
        $service->update([
            'name' => $name,
            'slug' => Service::generateUniqueSlug($name, $service->id),
        ]);

        return back()->with('success', "Service name updated to \"{$service->name}\".");
    }

    public function updateTagline(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'tagline' => ['nullable', 'string', 'max:255'],
        ]);

        $tagline = isset($data['tagline']) ? trim((string) $data['tagline']) : null;
        $service->update([
            'tagline' => $tagline === '' ? null : $tagline,
        ]);

        return back()->with('success', 'Short tagline updated successfully.');
    }

    public function updateGroup(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'service_group_id' => ['nullable', 'integer', 'exists:service_groups,id'],
        ]);

        $groupId = ! empty($data['service_group_id']) ? (int) $data['service_group_id'] : null;
        $service->update(['service_group_id' => $groupId]);

        $groupName = $groupId ? optional(ServiceGroup::find($groupId))->name : null;
        $message = $groupName
            ? "Service \"{$service->name}\" moved to group \"{$groupName}\"."
            : "Service \"{$service->name}\" moved to Ungrouped.";

        return back()->with('success', $message);
    }

    public function updateOrder(Request $request, Service $service)
    {
        $this->ensureAdmin();

        if ($request->filled('direction')) {
            $request->validate([
                'direction' => ['required', Rule::in(['up', 'down'])],
            ]);

            DB::transaction(function () use ($request, $service) {
                $ordered = Service::ordered()->lockForUpdate()->get()->values();
                foreach ($ordered as $idx => $item) {
                    $expectedOrder = $idx + 1;
                    if ((int) $item->sort_order !== $expectedOrder) {
                        $item->update(['sort_order' => $expectedOrder]);
                    }
                }

                $currentIdx = $ordered->search(fn ($item) => (int) $item->id === (int) $service->id);
                if ($currentIdx === false) {
                    return;
                }

                $targetIdx = $request->input('direction') === 'up' ? $currentIdx - 1 : $currentIdx + 1;
                if (! isset($ordered[$targetIdx])) {
                    return;
                }

                $currentItem = $ordered[$currentIdx];
                $targetItem = $ordered[$targetIdx];

                $currentOrder = (int) $currentItem->sort_order;
                $currentItem->update(['sort_order' => (int) $targetItem->sort_order]);
                $targetItem->update(['sort_order' => $currentOrder]);
            });

            return back()->with('success', "Order updated for \"{$service->name}\".");
        }

        $data = $request->validate([
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $service->update(['sort_order' => (int) $data['sort_order']]);

        return back()->with('success', "Order updated for \"{$service->name}\".");
    }

    public function saveOrder(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['required', 'integer', 'exists:services,id'],
        ]);

        $orderedIds = array_values(array_unique(array_map('intval', $data['ordered_ids'])));

        DB::transaction(function () use ($orderedIds) {
            $allServices = Service::ordered()->lockForUpdate()->get()->values();

            // Normalize global sort_order 1..N first so slot assignment is always clean
            $slotById = [];
            foreach ($allServices as $index => $item) {
                $slot = $index + 1;
                if ((int) $item->sort_order !== $slot) {
                    $item->update(['sort_order' => $slot]);
                }
                $slotById[(int) $item->id] = $slot;
            }

            $targetSlots = [];
            foreach ($orderedIds as $id) {
                if (isset($slotById[$id])) {
                    $targetSlots[] = $slotById[$id];
                }
            }
            sort($targetSlots);

            foreach ($orderedIds as $position => $id) {
                if (isset($targetSlots[$position])) {
                    Service::where('id', $id)->update(['sort_order' => $targetSlots[$position]]);
                }
            }
        });

        return back()->with('success', 'Service order saved successfully.');
    }

    public function toggleAll(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'action' => ['required', Rule::in(['enable', 'disable'])],
        ]);

        $enable = $request->input('action') === 'enable';
        Service::query()->update(['is_active' => $enable]);

        $label = $enable ? 'enabled' : 'disabled';

        return back()->with('success', "All services have been {$label}.");
    }

    public function destroy(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $serviceName = $service->name;
        $iconPath = $service->icon_path;
        $groupId = $service->service_group_id;
        $fieldReferenceImages = Schema::hasColumn('service_fields', 'reference_image_path')
            ? $service->fields()->whereNotNull('reference_image_path')->pluck('reference_image_path')->all()
            : [];

        $service->delete();

        if ($iconPath && Storage::disk('public')->exists($iconPath)) {
            Storage::disk('public')->delete($iconPath);
        }
        foreach (array_unique(array_filter($fieldReferenceImages)) as $refImgPath) {
            if (Storage::disk('public')->exists($refImgPath)) {
                Storage::disk('public')->delete($refImgPath);
            }
        }

        $targetRoute = $groupId
            ? route('admin.service-groups.show', $groupId)
            : route('admin.service-groups.ungrouped');

        return redirect($targetRoute)
            ->with('success', "Service \"{$serviceName}\" has been deleted.");
    }

    public function allSubmissions(Request $request)
    {
        $this->ensureAdmin();

        $search = trim((string) $request->input('search'));
        $status = (string) $request->input('status', '');
        $serviceId = $request->filled('service_id') ? (int) $request->input('service_id') : null;

        $baseQuery = ServiceSubmission::query()
            ->when($serviceId, fn ($q) => $q->where('service_id', $serviceId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    if (is_numeric($search)) {
                        $sub->orWhere('id', (int) $search);
                    }
                    $sub->orWhere('admin_note', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('mobile', 'like', "%{$search}%");
                        })
                        ->orWhereHas('service', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%");
                        });
                });
            });

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'Pending' => (clone $baseQuery)->where('status', 'Pending')->count(),
            'Completed' => (clone $baseQuery)->where('status', 'Completed')->count(),
            'In Review' => (clone $baseQuery)->where('status', 'In Review')->count(),
            'Cancelled' => (clone $baseQuery)->where('status', 'Cancelled')->count(),
        ];

        $submissions = (clone $baseQuery)
            ->with(['user', 'service'])
            ->when(in_array($status, ServiceSubmission::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $services = Service::ordered()->get(['id', 'name']);

        return view('admin.services.all-submissions', [
            'submissions' => $submissions,
            'services' => $services,
            'search' => $search,
            'status' => $status,
            'serviceId' => $serviceId,
            'statuses' => ServiceSubmission::STATUSES,
            'counts' => $counts,
        ]);
    }

    public function bulkCompleteAllSubmissions(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'submission_ids' => ['required', 'array', 'min:1'],
            'submission_ids.*' => ['required', 'integer'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $data['submission_ids'])));

        $submissions = ServiceSubmission::with(['service', 'user'])
            ->whereIn('id', $ids)
            ->get();

        $updatedCount = 0;
        $skippedCancelled = 0;

        foreach ($submissions as $submission) {
            if ($submission->status === 'Cancelled') {
                $skippedCancelled++;
                continue;
            }

            if ($submission->status !== 'Completed') {
                $submission->update([
                    'status' => 'Completed',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);
                $updatedCount++;

                if (Schema::hasTable('notifications') && $submission->user) {
                    $submission->user->notify(new ServiceSubmissionAcceptedNotification($submission));
                }
            }
        }

        if ($updatedCount === 0 && $skippedCancelled > 0) {
            return back()->with('error', 'Cancelled submissions cannot be marked as Completed.');
        }

        $message = $updatedCount > 0
            ? "{$updatedCount} " . Str::plural('result', $updatedCount) . ' marked as Completed.'
            : 'Selected submissions are already marked as Completed.';

        if ($skippedCancelled > 0) {
            $message .= " ({$skippedCancelled} cancelled submission(s) skipped.)";
        }

        return back()->with('success', $message);
    }

    public function submissions(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $search = trim((string) $request->input('search'));
        $status = $request->input('status');

        $submissions = ServiceSubmission::with('user')
            ->where('service_id', $service->id)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    if (is_numeric($search)) {
                        $sub->orWhere('id', (int) $search);
                    }
                    $sub->orWhere('admin_note', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('mobile', 'like', "%{$search}%");
                        });
                });
            })
            ->when(in_array($status, ServiceSubmission::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.submissions', [
            'service' => $service,
            'submissions' => $submissions,
            'search' => $search,
            'status' => $status,
            'statuses' => ServiceSubmission::STATUSES,
        ]);
    }

    public function showSubmission(Service $service, ServiceSubmission $submission)
    {
        $this->ensureAdmin();
        abort_unless($submission->service_id === $service->id, 404);

        if (Schema::hasTable('notifications')) {
            auth()->user()
                ->unreadNotifications()
                ->where('type', ServiceSubmittedNotification::class)
                ->get()
                ->filter(fn ($notification) => (int) ($notification->data['submission_id'] ?? 0) === (int) $submission->id)
                ->each->markAsRead();
        }

        if ($submission->status === 'Pending') {
            $submission->update([
                'status' => 'In Review',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            if (Schema::hasTable('notifications')) {
                $submission->loadMissing(['service', 'user']);
                if ($submission->user) {
                    $submission->user->notify(new ServiceSubmissionAcceptedNotification($submission));
                }
            }
        }

        $submission->load(['user', 'reviewer']);

        return view('admin.services.submission-show', [
            'service' => $service,
            'submission' => $submission,
            'statuses' => ServiceSubmission::STATUSES,
        ]);
    }

    public function downloadSubmissionPdf(Service $service, ServiceSubmission $submission, ServiceSubmissionPdfGenerator $pdfGenerator)
    {
        $this->ensureAdmin();
        abort_unless($submission->service_id === $service->id, 404);

        return $pdfGenerator->download($service, $submission);
    }

    public function bulkCompleteSubmissions(Request $request, Service $service)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'submission_ids' => ['required', 'array', 'min:1'],
            'submission_ids.*' => ['required', 'integer'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $data['submission_ids'])));

        $submissions = ServiceSubmission::with(['service', 'user'])
            ->where('service_id', $service->id)
            ->whereIn('id', $ids)
            ->get();

        $updatedCount = 0;
        $skippedCancelled = 0;

        foreach ($submissions as $submission) {
            if ($submission->status === 'Cancelled') {
                $skippedCancelled++;
                continue;
            }

            if ($submission->status !== 'Completed') {
                $submission->update([
                    'status' => 'Completed',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);
                $updatedCount++;

                if (Schema::hasTable('notifications') && $submission->user) {
                    $submission->user->notify(new ServiceSubmissionAcceptedNotification($submission));
                }
            }
        }

        if ($updatedCount === 0 && $skippedCancelled > 0) {
            return back()->with('error', 'Cancelled submissions cannot be marked as Completed.');
        }

        $message = $updatedCount > 0
            ? "{$updatedCount} " . Str::plural('result', $updatedCount) . ' marked as Completed.'
            : 'Selected submissions are already marked as Completed.';

        if ($skippedCancelled > 0) {
            $message .= " ({$skippedCancelled} cancelled submission(s) skipped.)";
        }

        return back()->with('success', $message);
    }

    public function updateSubmission(Request $request, Service $service, ServiceSubmission $submission)
    {
        $this->ensureAdmin();
        abort_unless($submission->service_id === $service->id, 404);

        if ($submission->status === 'Cancelled') {
            return redirect()
                ->route('admin.services.submissions.show', [$service->id, $submission->id])
                ->with('error', 'This result is permanently cancelled and cannot be modified because the funds have been refunded.');
        }

        if ($submission->status === 'Completed') {
            return redirect()
                ->route('admin.services.submissions.show', [$service->id, $submission->id])
                ->with('error', 'Completed results cannot be edited directly. Use Edit Status to change the status first.');
        }

        $data = $request->validate([
            'status' => ['nullable', Rule::in(ServiceSubmission::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:5000'],
            'result_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx', 'max:5120'],
            'remove_result_file' => ['nullable', 'boolean'],
        ]);

        $targetStatus = $data['status'] ?? 'Completed';

        $newResultPath = null;
        $newResultName = $submission->result_file_name;
        $oldResultToDelete = null;

        $previousStatus = (string) $submission->status;
        $previousNote = (string) ($submission->admin_note ?? '');
        $previousResultPath = $submission->result_file_path;

        try {
            if ($request->hasFile('result_file')) {
                $file = $request->file('result_file');
                $targetDir = "service-results/{$service->id}";
                Storage::disk('public')->makeDirectory($targetDir);
                $newResultPath = $file->store($targetDir, 'public');

                if (! is_string($newResultPath) || $newResultPath === '') {
                    throw new \RuntimeException('Failed to store uploaded result file.');
                }

                $newResultPath = ltrim(str_replace('\\', '/', $newResultPath), '/');
                $newResultName = $file->getClientOriginalName();
                $oldResultToDelete = $submission->result_file_path;
            } elseif ($request->boolean('remove_result_file') && $submission->result_file_path) {
                $oldResultToDelete = $submission->result_file_path;
                $newResultPath = '';
                $newResultName = null;
            }

            $updatePayload = [
                'status' => $targetStatus,
                'admin_note' => $data['admin_note'] ?? null,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ];

            if ($newResultPath !== null) {
                $updatePayload['result_file_path'] = $newResultPath === '' ? null : $newResultPath;
                $updatePayload['result_file_name'] = $newResultName;
            }

            $refunded = false;
            DB::transaction(function () use ($submission, $updatePayload, $targetStatus, &$refunded) {
                if ($targetStatus === 'Cancelled') {
                    $refunded = $submission->refundToUser();
                }
                $submission->update($updatePayload);
            });

            if ($oldResultToDelete && Storage::disk('public')->exists($oldResultToDelete)) {
                Storage::disk('public')->delete($oldResultToDelete);
            }

            $hasResultChange = $previousStatus !== (string) $submission->status
                || $previousNote !== (string) ($submission->admin_note ?? '')
                || $previousResultPath !== $submission->result_file_path;

            if ($hasResultChange && Schema::hasTable('notifications')) {
                $submission->loadMissing(['service', 'user', 'reviewer']);
                if ($submission->user) {
                    $submission->user->notify(new ServiceSubmissionAcceptedNotification($submission));
                }
            }

            $msg = $targetStatus === 'Cancelled' && $refunded
                ? 'Result cancelled and ' . number_format((float) $submission->amount_charged, 2) . ' TK refunded to user.'
                : 'Submission review & result saved successfully.';

            return redirect()
                ->route('admin.services.submissions.show', [$service->id, $submission->id])
                ->with('success', $msg);
        } catch (\Throwable $e) {
            if ($newResultPath && $newResultPath !== '' && Storage::disk('public')->exists($newResultPath)) {
                Storage::disk('public')->delete($newResultPath);
            }

            throw $e;
        }
    }

    public function updateSubmissionStatus(Request $request, Service $service, ServiceSubmission $submission)
    {
        $this->ensureAdmin();
        abort_unless($submission->service_id === $service->id, 404);

        if ($submission->status === 'Cancelled') {
            return back()->with('error', 'Cancelled results are permanent and cannot be changed because funds have already been refunded.');
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(ServiceSubmission::STATUSES)],
        ]);

        $newStatus = $data['status'];
        $previousStatus = (string) $submission->status;
        $refunded = false;

        DB::transaction(function () use ($submission, $newStatus, &$refunded) {
            if ($newStatus === 'Cancelled') {
                $refunded = $submission->refundToUser();
            }

            $submission->update([
                'status' => $newStatus,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        if ($previousStatus !== $newStatus && Schema::hasTable('notifications')) {
            $submission->loadMissing(['service', 'user', 'reviewer']);
            if ($submission->user) {
                $submission->user->notify(new ServiceSubmissionAcceptedNotification($submission));
            }
        }

        if ($newStatus === 'Cancelled') {
            $msg = $refunded
                ? 'Result cancelled and ' . number_format((float) $submission->amount_charged, 2) . ' TK refunded to user.'
                : 'Result cancelled permanently.';
        } else {
            $msg = "Submission status updated to {$newStatus}.";
        }

        return redirect()
            ->route('admin.services.submissions.show', [$service->id, $submission->id])
            ->with('success', $msg);
    }

    public function cancelSubmission(Service $service, ServiceSubmission $submission)
    {
        $this->ensureAdmin();
        abort_unless($submission->service_id === $service->id, 404);

        $previousStatus = (string) $submission->status;
        $refunded = false;

        DB::transaction(function () use ($submission, &$refunded) {
            $refunded = $submission->refundToUser();
            $submission->update([
                'status' => 'Cancelled',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        if ($previousStatus !== 'Cancelled' && Schema::hasTable('notifications')) {
            $submission->loadMissing(['service', 'user']);
            if ($submission->user) {
                $submission->user->notify(new ServiceSubmissionAcceptedNotification($submission));
            }
        }

        $msg = $refunded
            ? 'Result cancelled and ' . number_format((float) $submission->amount_charged, 2) . ' TK refunded to user.'
            : 'Result cancelled successfully.';

        return back()->with('success', $msg);
    }

    public function destroySubmission(Service $service, ServiceSubmission $submission)
    {
        $this->ensureAdmin();
        abort_unless($submission->service_id === $service->id, 404);

        $filesToDelete = $this->extractSubmissionFiles($submission);

        DB::transaction(function () use ($submission) {
            $submission->refundToUser();
            $submission->delete();
        });

        foreach (array_unique(array_filter($filesToDelete)) as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('admin.services.submissions', $service->id)
            ->with('success', 'Submission deleted successfully.');
    }

    private function validateServicePayload(Request $request): array
    {
        $rules = [
            'service_group_id' => ['nullable', 'integer', 'exists:service_groups,id'],
            'new_group_name' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'information' => ['nullable', 'string', 'max:5000'],
            'notification' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'is_active' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'icon_class' => ['nullable', 'string', 'max:100', 'regex:/^(fa|fas|far|fab)\s+fa-[a-z0-9-]+$/i'],
            'remove_icon' => ['nullable', 'boolean'],
            'fields' => ['required', 'array', 'min:1'],
            'fields.*.id' => ['nullable', 'integer'],
            'fields.*.label' => ['required', 'string', 'max:255'],
            'fields.*.type' => ['required', Rule::in(array_keys(ServiceField::TYPES))],
            'fields.*.placeholder' => ['nullable', 'string', 'max:255'],
            'fields.*.is_required' => ['nullable', 'boolean'],
            'fields.*.options' => ['nullable', 'array'],
            'fields.*.options.*' => ['nullable', 'string', 'max:255'],
            'fields.*.allowed_file_types' => ['nullable', 'array'],
            'fields.*.allowed_file_types.*' => ['nullable', Rule::in(array_keys(ServiceField::FILE_TYPE_SPECS))],
            'fields.*.reference_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'fields.*.remove_reference_image' => ['nullable', 'boolean'],
        ];

        $messages = [
            'icon.max' => 'Service icon must not exceed 5MB.',
            'icon_class.regex' => 'Please select a valid Font Awesome icon.',
            'fields.required' => 'Please add at least one form field.',
            'fields.min' => 'Please add at least one form field.',
            'fields.*.label.required' => 'Every form field must have a label.',
            'fields.*.reference_image.image' => 'Field reference file must be a valid image.',
            'fields.*.reference_image.mimes' => 'Field reference image must be JPG, PNG, GIF, or WEBP.',
            'fields.*.reference_image.max' => 'Field reference image must not exceed 5MB.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        $validator->after(function ($validator) use ($request) {
            $fields = $request->input('fields', []);
            if (! is_array($fields)) {
                return;
            }

            foreach ($fields as $index => $field) {
                $type = $field['type'] ?? '';

                if (in_array($type, ServiceField::OPTION_TYPES, true)) {
                    $options = array_values(array_filter(
                        array_map(fn ($v) => trim((string) $v), $field['options'] ?? []),
                        fn ($v) => $v !== ''
                    ));

                    if (count($options) < 1) {
                        $validator->errors()->add(
                            "fields.{$index}.options",
                            'Please add at least one option for "' . ($field['label'] ?? 'Field #' . ($index + 1)) . '".'
                        );
                    }
                }

                if ($type === 'file') {
                    $allowed = array_values(array_filter($field['allowed_file_types'] ?? []));
                    if (count($allowed) < 1) {
                        $validator->errors()->add(
                            "fields.{$index}.allowed_file_types",
                            'Please select at least one allowed file type for "' . ($field['label'] ?? 'Field #' . ($index + 1)) . '".'
                        );
                    }
                }
            }
        });

        $validated = $validator->validate();
        $validated['is_active'] = $request->boolean('is_active', false);

        return $validated;
    }

    private function resolveServiceGroupId(array $validated): ?int
    {
        if (! Schema::hasTable('service_groups') || ! Schema::hasColumn('services', 'service_group_id')) {
            return null;
        }

        $newGroupName = isset($validated['new_group_name']) ? trim((string) $validated['new_group_name']) : '';
        if ($newGroupName !== '') {
            $existing = ServiceGroup::whereRaw('LOWER(name) = ?', [mb_strtolower($newGroupName)])->first();
            if ($existing) {
                return (int) $existing->id;
            }

            $groupAttrs = [
                'name' => $newGroupName,
                'slug' => ServiceGroup::generateUniqueSlug($newGroupName),
                'sort_order' => ((int) ServiceGroup::max('sort_order')) + 1,
                'created_by' => auth()->id(),
            ];
            if (Schema::hasColumn('service_groups', 'icon_class')) {
                $groupAttrs['icon_class'] = ServiceGroup::DEFAULT_ICON_CLASS;
            }
            $created = ServiceGroup::create($groupAttrs);

            return (int) $created->id;
        }

        return ! empty($validated['service_group_id']) ? (int) $validated['service_group_id'] : null;
    }

    private function syncFields(
        Service $service,
        Request $request,
        array $submittedFields,
        array &$uploadedFieldImages = [],
        array &$oldFieldImagesToDelete = []
    ): void {
        $existingFields = $service->fields()->get()->keyBy('id');
        $hasReferenceImageColumn = Schema::hasColumn('service_fields', 'reference_image_path');
        $keptIds = [];
        $usedKeys = [];

        // Temporarily prefix existing field_keys so renaming/swapping keys never hits the unique constraint
        foreach ($existingFields as $existingField) {
            $tmpKey = '__tmp_' . $existingField->id . '_' . Str::limit($existingField->field_key, 180, '');
            $existingField->update(['field_key' => $tmpKey]);
        }

        $sortOrder = 0;
        foreach ($submittedFields as $rawIndex => $rawField) {
            $fieldId = isset($rawField['id']) && $rawField['id'] !== '' ? (int) $rawField['id'] : null;
            $existing = $fieldId ? $existingFields->get($fieldId) : null;

            $baseKey = Str::slug($rawField['label'], '_');
            if ($baseKey === '') {
                $baseKey = 'field_' . ($sortOrder + 1);
            }
            $fieldKey = $baseKey;
            $suffix = 2;
            while (in_array($fieldKey, $usedKeys, true)) {
                $fieldKey = $baseKey . '_' . $suffix;
                $suffix++;
            }
            $usedKeys[] = $fieldKey;

            $type = $rawField['type'];
            $options = null;
            if (in_array($type, ServiceField::OPTION_TYPES, true)) {
                $options = array_values(array_unique(array_filter(
                    array_map(fn ($v) => trim((string) $v), $rawField['options'] ?? []),
                    fn ($v) => $v !== ''
                )));
            }

            $allowedFileTypes = null;
            if ($type === 'file') {
                $allowedFileTypes = array_values(array_unique(array_intersect(
                    array_keys(ServiceField::FILE_TYPE_SPECS),
                    $rawField['allowed_file_types'] ?? []
                )));
            } elseif ($type === 'image') {
                $allowedFileTypes = ['image'];
            }

            $attributes = [
                'label' => trim((string) $rawField['label']),
                'field_key' => $fieldKey,
                'type' => $type,
                'options' => $options,
                'allowed_file_types' => $allowedFileTypes,
                'placeholder' => isset($rawField['placeholder']) ? trim((string) $rawField['placeholder']) : null,
                'is_required' => ! empty($rawField['is_required']),
                'sort_order' => $sortOrder,
            ];

            if ($hasReferenceImageColumn) {
                $currentRefPath = $existing?->reference_image_path;
                $removeRef = ! empty($rawField['remove_reference_image']);

                if ($request->hasFile("fields.{$rawIndex}.reference_image")) {
                    $newRefPath = $request->file("fields.{$rawIndex}.reference_image")
                        ->store('services/field-references', 'public');
                    $uploadedFieldImages[] = $newRefPath;
                    if ($currentRefPath) {
                        $oldFieldImagesToDelete[] = $currentRefPath;
                    }
                    $attributes['reference_image_path'] = $newRefPath;
                } elseif ($removeRef) {
                    if ($currentRefPath) {
                        $oldFieldImagesToDelete[] = $currentRefPath;
                    }
                    $attributes['reference_image_path'] = null;
                } else {
                    $attributes['reference_image_path'] = $currentRefPath;
                }
            }

            if ($existing) {
                // Temporarily ensure no unique constraint collision on field_key if swapping keys
                $existing->update($attributes);
                $keptIds[] = $existing->id;
            } else {
                $created = $service->fields()->create($attributes);
                $keptIds[] = $created->id;
            }

            $sortOrder++;
        }

        // Collect reference images from removed fields before deleting them
        if ($hasReferenceImageColumn) {
            foreach ($existingFields as $existingField) {
                if (! in_array($existingField->id, $keptIds, true) && $existingField->reference_image_path) {
                    $oldFieldImagesToDelete[] = $existingField->reference_image_path;
                }
            }
        }

        // Delete removed fields
        $service->fields()->whereNotIn('id', $keptIds)->delete();
    }

    private function extractSubmissionFiles(ServiceSubmission $submission): array
    {
        $paths = [];
        if ($submission->result_file_path) {
            $paths[] = $submission->result_file_path;
        }

        foreach (($submission->form_data ?? []) as $entry) {
            if (in_array($entry['type'] ?? '', ['image', 'file'], true) && ! empty($entry['value'])) {
                $paths[] = $entry['value'];
            }
        }

        return $paths;
    }
}
