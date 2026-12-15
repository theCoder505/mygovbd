<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ServiceGroupController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && (int) auth()->user()->role === 1, 403, 'Unauthorized');
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $search = trim((string) $request->input('search'));

        $serviceGroups = ServiceGroup::withCount([
            'services',
            'services as active_services_count' => fn ($q) => $q->where('is_active', true),
        ])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->ordered()
            ->get();

        $totalGroups = ServiceGroup::count();
        $totalServices = Service::count();
        $activeServices = Service::where('is_active', true)->count();
        $ungroupedServicesCount = Service::whereNull('service_group_id')->count();
        $ungroupedActiveCount = Service::whereNull('service_group_id')->where('is_active', true)->count();

        return view('admin.service-groups.index', compact(
            'serviceGroups',
            'search',
            'totalGroups',
            'totalServices',
            'activeServices',
            'ungroupedServicesCount',
            'ungroupedActiveCount'
        ));
    }

    public function create()
    {
        $this->ensureAdmin();

        $services = Service::with('group')->ordered()->get();

        return view('admin.service-groups.create', compact('services'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'icon_class' => ['nullable', 'string', 'max:100', 'regex:/^(fa|fas|far|fab)\s+fa-[a-z0-9-]+$/i'],
            'icon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'remove_icon' => ['nullable', 'boolean'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
            'redirect_to' => ['nullable', 'string'],
        ], [
            'icon.max' => 'Group icon must not exceed 5MB.',
            'icon_class.regex' => 'Please select a valid Font Awesome icon.',
        ]);

        $name = trim($data['name']);
        if ($name === '') {
            return back()->withErrors(['name' => 'Group name cannot be empty.'])->withInput();
        }

        $duplicate = ServiceGroup::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists();
        if ($duplicate) {
            return back()->with('error', "A service group named \"{$name}\" already exists.")->withInput();
        }

        $serviceIds = array_values(array_unique(array_map('intval', $data['service_ids'] ?? [])));
        $isActive = $request->has('is_active') ? $request->boolean('is_active') : true;
        $iconClass = normalize_fa_icon_class($data['icon_class'] ?? null, ServiceGroup::DEFAULT_ICON_CLASS);
        $uploadedIconPath = null;

        try {
            if ($request->hasFile('icon')) {
                $uploadedIconPath = $request->file('icon')->store('service-groups/icons', 'public');
            }

            $group = DB::transaction(function () use ($name, $serviceIds, $isActive, $iconClass, $uploadedIconPath) {
                $attributes = [
                    'name' => $name,
                    'slug' => ServiceGroup::generateUniqueSlug($name),
                    'sort_order' => ((int) ServiceGroup::max('sort_order')) + 1,
                    'created_by' => auth()->id(),
                ];
                if (Schema::hasColumn('service_groups', 'is_active')) {
                    $attributes['is_active'] = $isActive;
                }
                if (Schema::hasColumn('service_groups', 'icon_class')) {
                    $attributes['icon_class'] = $iconClass;
                }
                if (Schema::hasColumn('service_groups', 'icon_path')) {
                    $attributes['icon_path'] = $uploadedIconPath;
                }

                $group = ServiceGroup::create($attributes);

                if ($serviceIds !== []) {
                    Service::whereIn('id', $serviceIds)->update(['service_group_id' => $group->id]);
                }

                return $group;
            });
        } catch (\Throwable $e) {
            if ($uploadedIconPath && Storage::disk('public')->exists($uploadedIconPath)) {
                Storage::disk('public')->delete($uploadedIconPath);
            }

            throw $e;
        }

        if (($data['redirect_to'] ?? '') === 'index') {
            return redirect()
                ->route('admin.service-groups.index')
                ->with('success', "Service group \"{$group->name}\" created successfully.");
        }

        return back()->with('success', "Service group \"{$group->name}\" created successfully.");
    }

    public function show(Request $request, ServiceGroup $serviceGroup)
    {
        $this->ensureAdmin();

        return $this->renderGroupServices($request, $serviceGroup);
    }

    public function ungrouped(Request $request)
    {
        $this->ensureAdmin();

        return $this->renderGroupServices($request, null);
    }

    public function update(Request $request, ServiceGroup $serviceGroup)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'icon_class' => ['nullable', 'string', 'max:100', 'regex:/^(fa|fas|far|fab)\s+fa-[a-z0-9-]+$/i'],
            'icon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'remove_icon' => ['nullable', 'boolean'],
        ], [
            'icon.max' => 'Group icon must not exceed 5MB.',
            'icon_class.regex' => 'Please select a valid Font Awesome icon.',
        ]);

        $updatePayload = [];
        $nameUpdated = false;

        if (array_key_exists('name', $data)) {
            $name = trim($data['name']);
            if ($name === '') {
                return back()->with('error', 'Group name cannot be empty.');
            }

            $duplicate = ServiceGroup::where('id', '!=', $serviceGroup->id)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->exists();
            if ($duplicate) {
                return back()->with('error', "Another service group named \"{$name}\" already exists.");
            }

            $nameUpdated = $name !== $serviceGroup->name;
            $updatePayload['name'] = $name;
            $updatePayload['slug'] = ServiceGroup::generateUniqueSlug($name, $serviceGroup->id);
        }

        $newIconPath = null;
        $oldIconToDelete = null;
        $iconUpdated = false;

        try {
            if ($request->hasFile('icon')) {
                $newIconPath = $request->file('icon')->store('service-groups/icons', 'public');
                $oldIconToDelete = $serviceGroup->icon_path;
                if (Schema::hasColumn('service_groups', 'icon_path')) {
                    $updatePayload['icon_path'] = $newIconPath;
                }
                $iconUpdated = true;
            } elseif ($request->boolean('remove_icon')) {
                $oldIconToDelete = $serviceGroup->icon_path;
                if (Schema::hasColumn('service_groups', 'icon_path')) {
                    $updatePayload['icon_path'] = null;
                }
                $iconUpdated = true;
            }

            if ($request->has('icon_class') && Schema::hasColumn('service_groups', 'icon_class')) {
                $updatePayload['icon_class'] = normalize_fa_icon_class(
                    $data['icon_class'] ?? null,
                    ServiceGroup::DEFAULT_ICON_CLASS
                );
                $iconUpdated = true;
            }

            if ($updatePayload !== []) {
                $serviceGroup->update($updatePayload);
            }

            if ($oldIconToDelete && Storage::disk('public')->exists($oldIconToDelete)) {
                Storage::disk('public')->delete($oldIconToDelete);
            }
        } catch (\Throwable $e) {
            if ($newIconPath && Storage::disk('public')->exists($newIconPath)) {
                Storage::disk('public')->delete($newIconPath);
            }

            throw $e;
        }

        if ($nameUpdated && $iconUpdated) {
            $message = "Service group \"{$serviceGroup->name}\" updated successfully.";
        } elseif ($iconUpdated && ! array_key_exists('name', $data)) {
            $message = "Icon updated for \"{$serviceGroup->name}\".";
        } else {
            $message = "Service group renamed to \"{$serviceGroup->name}\".";
        }

        return back()->with('success', $message);
    }

    public function toggleStatus(ServiceGroup $serviceGroup)
    {
        $this->ensureAdmin();

        $serviceGroup->update(['is_active' => ! $serviceGroup->is_active]);
        $msg = $serviceGroup->is_active
            ? "Service group \"{$serviceGroup->name}\" is now visible to users."
            : "Service group \"{$serviceGroup->name}\" is now hidden from users.";

        return back()->with('success', $msg);
    }

    public function saveOrder(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['required', 'integer', 'exists:service_groups,id'],
        ]);

        $orderedIds = array_values(array_unique(array_map('intval', $data['ordered_ids'])));

        DB::transaction(function () use ($orderedIds) {
            $allGroups = ServiceGroup::ordered()->lockForUpdate()->get()->values();

            $slotById = [];
            foreach ($allGroups as $index => $item) {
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
                    ServiceGroup::where('id', $id)->update(['sort_order' => $targetSlots[$position]]);
                }
            }
        });

        return back()->with('success', 'Group order saved successfully.');
    }

    public function destroy(ServiceGroup $serviceGroup)
    {
        $this->ensureAdmin();

        $groupName = $serviceGroup->name;
        $iconPath = $serviceGroup->icon_path;

        DB::transaction(function () use ($serviceGroup) {
            Service::where('service_group_id', $serviceGroup->id)
                ->update(['service_group_id' => null]);

            $serviceGroup->delete();
        });

        if ($iconPath && Storage::disk('public')->exists($iconPath)) {
            Storage::disk('public')->delete($iconPath);
        }

        return redirect()
            ->route('admin.service-groups.index')
            ->with('success', "Service group \"{$groupName}\" deleted. Its services are now ungrouped.");
    }

    private function renderGroupServices(Request $request, ?ServiceGroup $serviceGroup)
    {
        $search = trim((string) $request->input('search'));
        $status = $request->input('status');

        $services = Service::with('group')
            ->withCount([
                'fields',
                'submissions',
                'submissions as pending_submissions_count' => fn ($q) => $q->where('status', 'Pending'),
            ])
            ->when($serviceGroup !== null, fn ($q) => $q->where('service_group_id', $serviceGroup->id))
            ->when($serviceGroup === null, fn ($q) => $q->whereNull('service_group_id'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('tagline', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'disabled', fn ($q) => $q->where('is_active', false))
            ->ordered()
            ->get();

        $serviceGroups = ServiceGroup::ordered()->get();

        $totalInGroup = Service::when($serviceGroup !== null, fn ($q) => $q->where('service_group_id', $serviceGroup->id))
            ->when($serviceGroup === null, fn ($q) => $q->whereNull('service_group_id'))
            ->count();
        $activeInGroup = Service::when($serviceGroup !== null, fn ($q) => $q->where('service_group_id', $serviceGroup->id))
            ->when($serviceGroup === null, fn ($q) => $q->whereNull('service_group_id'))
            ->where('is_active', true)
            ->count();

        return view('admin.service-groups.show', compact(
            'serviceGroup',
            'services',
            'serviceGroups',
            'search',
            'status',
            'totalInGroup',
            'activeInGroup'
        ));
    }
}
