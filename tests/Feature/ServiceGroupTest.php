<?php

namespace Tests\Feature;

use App\Models\PaymentTransaction;
use App\Models\Service;
use App\Models\ServiceGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ServiceGroupTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(int $role = 2, float $balance = 0): User
    {
        $user = User::factory()->create([
            'role' => $role,
            'mobile' => '01700000002',
        ]);

        if ($balance > 0) {
            PaymentTransaction::create([
                'user_id' => $user->id,
                'paymentID' => 'TESTPAY-GRP',
                'trxID' => 'TESTTRX-GRP',
                'paymentExecuteTime' => now()->format('Y-m-d'),
                'amount' => $balance,
                'currency' => 'BDT',
                'merchantInvoice' => 'INV-GRP',
                'transactionStatus' => 'Completed',
            ]);
        }

        return $user;
    }

    public function test_non_admin_cannot_manage_service_groups()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2);

        $group = ServiceGroup::create([
            'name' => 'Identity Group',
            'slug' => 'identity-group',
            'sort_order' => 1,
            'created_by' => $admin->id,
        ]);

        $service = Service::create([
            'service_group_id' => $group->id,
            'name' => 'NID Copy',
            'slug' => 'nid-copy-' . uniqid(),
            'price' => 50,
            'is_active' => true,
            'sort_order' => 1,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($user)
            ->post(route('admin.service-groups.store'), ['name' => 'Hack Group'])
            ->assertStatus(403);

        $this->actingAs($user)
            ->patch(route('admin.service-groups.update', $group->id), ['name' => 'Hacked'])
            ->assertStatus(403);

        $this->actingAs($user)
            ->patch(route('admin.service-groups.update-order', $group->id), ['direction' => 'up'])
            ->assertStatus(403);

        $this->actingAs($user)
            ->delete(route('admin.service-groups.destroy', $group->id))
            ->assertStatus(403);

        $this->actingAs($user)
            ->patch(route('admin.services.update-group', $service->id), ['service_group_id' => null])
            ->assertStatus(403);
    }

    public function test_admin_can_create_and_rename_service_group_and_user_end_reflects_changes()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        // 1. Admin creates a service group
        $this->actingAs($admin)
            ->post(route('admin.service-groups.store'), ['name' => 'Identity Services'])
            ->assertRedirect();

        $group = ServiceGroup::where('name', 'Identity Services')->firstOrFail();

        // 2. Admin creates a service inside that group and a second service via new_group_name
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $group->id,
            'name' => 'Smart Card Reissue',
            'tagline' => 'Smart NID Card',
            'price' => 100,
            'is_active' => 1,
            'fields' => [['label' => 'NID Number', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect(route('admin.services.index'));

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'new_group_name' => 'Travel & Passport',
            'name' => 'E-Passport Check',
            'tagline' => 'Passport Status',
            'price' => 75,
            'is_active' => 1,
            'fields' => [['label' => 'Application ID', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect(route('admin.services.index'));

        $nidService = Service::where('name', 'Smart Card Reissue')->firstOrFail();
        $passportGroup = ServiceGroup::where('name', 'Travel & Passport')->firstOrFail();
        $passportService = Service::where('name', 'E-Passport Check')->firstOrFail();

        $this->assertEquals($group->id, $nidService->service_group_id);
        $this->assertEquals($passportGroup->id, $passportService->service_group_id);

        // 3. User end (dashboard + sidebar + service page) shows services grouped under their group names
        $userDashboardHtml = $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Identity Services')
            ->assertSee('Travel &amp; Passport', false)
            ->assertSee('Smart Card Reissue')
            ->assertSee('Smart NID Card')
            ->assertSee('E-Passport Check')
            ->getContent();

        $posIdentity = strpos($userDashboardHtml, 'Identity Services');
        $posNid = strpos($userDashboardHtml, 'Smart NID Card');
        $posTravel = strpos($userDashboardHtml, 'Travel &amp; Passport');
        $this->assertNotFalse($posIdentity);
        $this->assertNotFalse($posNid);
        $this->assertNotFalse($posTravel);
        $this->assertTrue($posIdentity < $posNid);

        $this->actingAs($user)
            ->get(route('services.show', $nidService->slug))
            ->assertOk()
            ->assertSee('Identity Services');

        // 4. Admin renames the group
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.update', $group->id), [
                'name' => 'National ID Portal',
            ])
            ->assertRedirect();

        $group->refresh();
        $this->assertEquals('National ID Portal', $group->name);

        // Renamed group immediately shows on user dashboard, user sidebar, service detail page, and admin pages
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('National ID Portal')
            ->assertDontSee('Identity Services')
            ->assertSee('Smart Card Reissue');

        $this->actingAs($user)
            ->get(route('services.show', $nidService->slug))
            ->assertOk()
            ->assertSee('National ID Portal')
            ->assertDontSee('Identity Services');

        $this->actingAs($admin)
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertSee('National ID Portal')
            ->assertDontSee('Identity Services');
    }

    public function test_admin_can_reassign_reorder_filter_and_delete_service_groups_safely()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 200);

        $this->actingAs($admin)->post(route('admin.service-groups.store'), ['name' => 'Group One'])->assertRedirect();
        $this->actingAs($admin)->post(route('admin.service-groups.store'), ['name' => 'Group Two'])->assertRedirect();

        $groupOne = ServiceGroup::where('name', 'Group One')->firstOrFail();
        $groupTwo = ServiceGroup::where('name', 'Group Two')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $groupOne->id,
            'name' => 'Movable Service',
            'tagline' => 'Movable Tag',
            'price' => 30,
            'is_active' => 1,
            'fields' => [['label' => 'Detail', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $service = Service::where('name', 'Movable Service')->firstOrFail();

        // Reassign service from Group One to Group Two inline
        $this->actingAs($admin)
            ->patch(route('admin.services.update-group', $service->id), [
                'service_group_id' => $groupTwo->id,
            ])
            ->assertRedirect();

        $service->refresh();
        $this->assertEquals($groupTwo->id, $service->service_group_id);

        // Filter Manage Services by Group Two vs Group One (checking the services table)
        $groupTwoHtml = $this->actingAs($admin)
            ->get(route('admin.services.index', ['group_id' => $groupTwo->id]))
            ->assertOk()
            ->getContent();
        $groupTwoTable = substr($groupTwoHtml, strpos($groupTwoHtml, '<table'));
        $this->assertStringContainsString('Movable Service', $groupTwoTable);

        $groupOneHtml = $this->actingAs($admin)
            ->get(route('admin.services.index', ['group_id' => $groupOne->id]))
            ->assertOk()
            ->getContent();
        $groupOneTable = substr($groupOneHtml, strpos($groupOneHtml, '<table'));
        $this->assertStringNotContainsString('Movable Service', $groupOneTable);

        // Reorder Group Two up (before Group One)
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.update-order', $groupTwo->id), ['direction' => 'up'])
            ->assertRedirect();

        $groupOne->refresh();
        $groupTwo->refresh();
        $this->assertTrue($groupTwo->sort_order < $groupOne->sort_order);

        // Deleting Group Two unassigns service without deleting the service
        $this->actingAs($admin)
            ->delete(route('admin.service-groups.destroy', $groupTwo->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('service_groups', ['id' => $groupTwo->id]);
        $service->refresh();
        $this->assertNull($service->service_group_id);

        // Service still appears for user (now ungrouped)
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Movable Service');
    }
}
