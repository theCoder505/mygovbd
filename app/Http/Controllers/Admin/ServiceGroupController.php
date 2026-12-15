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

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = trim($data['name']);
        if ($name === '') {
            return back()->withErrors(['group_name' => 'Group name cannot be empty.'])->withInput();
        }

        $duplicate = ServiceGroup::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists();
        if ($duplicate) {
            return back()->with('error', "A service group named \"{$name}\" already exists.");
        }

        $group = ServiceGroup::create([
            'name' => $name,
            'slug' => ServiceGroup::generateUniqueSlug($name),
            'sort_order' => ((int) ServiceGroup::max('sort_order')) + 1,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', "Service group \"{$group->name}\" created successfully.");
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

        return back()->with('success', "Service group \"{$groupName}\" deleted. Its services are now ungrouped.");
    }
}
