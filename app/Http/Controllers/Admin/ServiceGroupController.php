<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
            'redirect_to' => ['nullable', 'string'],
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

        $group = DB::transaction(function () use ($name, $serviceIds) {
            $group = ServiceGroup::create([
                'name' => $name,
                'slug' => ServiceGroup::generateUniqueSlug($name),
                'sort_order' => ((int) ServiceGroup::max('sort_order')) + 1,
                'created_by' => auth()->id(),
            ]);

            if ($serviceIds !== []) {
                Service::whereIn('id', $serviceIds)->update(['service_group_id' => $group->id]);
            }

            return $group;
        });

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
            'name' => ['required', 'string', 'max:255'],
        ]);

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

        $serviceGroup->update([
            'name' => $name,
            'slug' => ServiceGroup::generateUniqueSlug($name, $serviceGroup->id),
        ]);

        return back()->with('success', "Service group renamed to \"{$serviceGroup->name}\".");
    }

    public function updateOrder(Request $request, ServiceGroup $serviceGroup)
    {
        $this->ensureAdmin();

        $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        DB::transaction(function () use ($request, $serviceGroup) {
            $ordered = ServiceGroup::ordered()->lockForUpdate()->get()->values();
            foreach ($ordered as $idx => $item) {
                $expectedOrder = $idx + 1;
                if ((int) $item->sort_order !== $expectedOrder) {
                    $item->update(['sort_order' => $expectedOrder]);
                }
            }

            $currentIdx = $ordered->search(fn ($item) => (int) $item->id === (int) $serviceGroup->id);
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

        return back()->with('success', "Order updated for group \"{$serviceGroup->name}\".");
    }

    public function destroy(ServiceGroup $serviceGroup)
    {
        $this->ensureAdmin();

        $groupName = $serviceGroup->name;

        DB::transaction(function () use ($serviceGroup) {
            Service::where('service_group_id', $serviceGroup->id)
                ->update(['service_group_id' => null]);

            $serviceGroup->delete();
        });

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
