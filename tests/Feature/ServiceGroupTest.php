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
            ->get(route('admin.service-groups.index'))
            ->assertStatus(403);

        $this->actingAs($user)
            ->get(route('admin.service-groups.create'))
            ->assertStatus(403);

        $this->actingAs($user)
            ->get(route('admin.service-groups.show', $group->id))
            ->assertStatus(403);

        $this->actingAs($user)
            ->get(route('admin.service-groups.ungrouped'))
            ->assertStatus(403);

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

    public function test_admin_sidebar_has_main_menu_group_links_and_two_level_manage_groups_flow()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        // 1. Admin sidebar shows Manage Groups, Create Group, Create Service directly in main menu (not submenu-services)
        $adminHome = $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee(route('admin.service-groups.index'))
            ->assertSee(route('admin.service-groups.create'))
            ->assertSee(route('admin.services.create'))
            ->assertSee('Manage Groups')
            ->assertSee('Create Group')
            ->assertSee('Create Service')
            ->assertDontSee('submenu-services')
            ->assertDontSee('Dynamic Services</a>', false);

        // 2. Create Group page renders in light theme and lets admin create a group
        $this->actingAs($admin)
            ->get(route('admin.service-groups.create'))
            ->assertOk()
            ->assertSee('Create Service Group')
            ->assertSee('background-color: #f4f6f9 !important;', false)
            ->assertDontSee('alert alert-')
            ->assertDontSee('return confirm(', false);

        $this->actingAs($admin)
            ->post(route('admin.service-groups.store'), [
                'name' => 'Identity Services',
                'redirect_to' => 'index',
            ])
            ->assertRedirect(route('admin.service-groups.index'));

        $group = ServiceGroup::where('name', 'Identity Services')->firstOrFail();

        // 3. Admin creates a service inside Identity Services with return_to=group -> redirects to group show page
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $group->id,
            'return_to' => 'group',
            'name' => 'Smart Card Reissue',
            'tagline' => 'Smart NID Card',
            'price' => 100,
            'is_active' => 1,
            'fields' => [['label' => 'NID Number', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect(route('admin.service-groups.show', $group->id));

        // Second group + service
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

        // 4. Manage Groups page shows all groups and links to each group's services page
        $manageGroupsHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.index'))
            ->assertOk()
            ->assertSee('background-color: #f4f6f9 !important;', false)
            ->assertDontSee('alert alert-')
            ->assertDontSee('return confirm(', false)
            ->assertSee('Identity Services')
            ->assertSee('Travel &amp; Passport', false)
            ->assertSee(route('admin.service-groups.show', $group->id))
            ->assertSee(route('admin.service-groups.show', $passportGroup->id))
            ->getContent();

        // Manage Groups main content does not list individual services table
        $this->assertStringNotContainsString('servicesTableBody', $manageGroupsHtml);

        // 5. Clicking a group shows ONLY that group's related services for management
        $groupShowHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.show', $group->id))
            ->assertOk()
            ->assertSee('background-color: #f4f6f9 !important;', false)
            ->assertDontSee('alert alert-')
            ->assertDontSee('return confirm(', false)
            ->assertSee('Identity Services')
            ->assertSee('Back to Manage Groups')
            ->getContent();

        $groupTable = substr($groupShowHtml, strpos($groupShowHtml, '<table'));
        $this->assertStringContainsString('Smart Card Reissue', $groupTable);
        $this->assertStringNotContainsString('E-Passport Check', $groupTable);

        // 6. User end (dashboard + service detail page + sidebar) shows services grouped under their group names
        $userDashboardHtml = $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Identity Services')
            ->assertSee('Travel &amp; Passport', false)
            ->assertSee('Smart Card Reissue')
            ->assertSee('Smart NID Card')
            ->assertSee('E-Passport Check')
            ->assertDontSee('Manage Groups')
            ->assertDontSee('Create Group')
            ->getContent();

        $posIdentity = strpos($userDashboardHtml, 'Identity Services');
        $posNid = strpos($userDashboardHtml, 'Smart NID Card');
        $this->assertNotFalse($posIdentity);
        $this->assertNotFalse($posNid);
        $this->assertTrue($posIdentity < $posNid);

        $this->actingAs($user)
            ->get(route('services.show', $nidService->slug))
            ->assertOk()
            ->assertSee('Identity Services');

        // 7. Admin renames the group; user end and admin pages reflect the new name
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.update', $group->id), [
                'name' => 'National ID Portal',
            ])
            ->assertRedirect();

        $group->refresh();
        $this->assertEquals('National ID Portal', $group->name);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('National ID Portal')
            ->assertDontSee('Identity Services')
            ->assertSee('Smart Card Reissue');

        $this->actingAs($admin)
            ->get(route('admin.service-groups.index'))
            ->assertOk()
            ->assertSee('National ID Portal')
            ->assertDontSee('Identity Services');

        $this->actingAs($admin)
            ->get(route('admin.service-groups.show', $group->id))
            ->assertOk()
            ->assertSee('National ID Portal');
    }

    public function test_admin_can_assign_services_on_create_group_reorder_and_delete_group_safely()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 200);

        // Create an ungrouped service first
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Movable Service',
            'tagline' => 'Movable Tag',
            'price' => 30,
            'is_active' => 1,
            'fields' => [['label' => 'Detail', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $service = Service::where('name', 'Movable Service')->firstOrFail();

        // Ungrouped services page shows it
        $ungroupedHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.ungrouped'))
            ->assertOk()
            ->assertSee('Ungrouped Services')
            ->getContent();
        $this->assertStringContainsString('Movable Service', substr($ungroupedHtml, strpos($ungroupedHtml, '<table')));

        // Create Group One while assigning Movable Service right from Create Group
        $this->actingAs($admin)
            ->post(route('admin.service-groups.store'), [
                'name' => 'Group One',
                'service_ids' => [$service->id],
                'redirect_to' => 'index',
            ])
            ->assertRedirect(route('admin.service-groups.index'));

        $this->actingAs($admin)
            ->post(route('admin.service-groups.store'), ['name' => 'Group Two', 'redirect_to' => 'index'])
            ->assertRedirect(route('admin.service-groups.index'));

        $groupOne = ServiceGroup::where('name', 'Group One')->firstOrFail();
        $groupTwo = ServiceGroup::where('name', 'Group Two')->firstOrFail();

        $service->refresh();
        $this->assertEquals($groupOne->id, $service->service_group_id);

        // Reassign service from Group One to Group Two inline
        $this->actingAs($admin)
            ->patch(route('admin.services.update-group', $service->id), [
                'service_group_id' => $groupTwo->id,
            ])
            ->assertRedirect();

        $service->refresh();
        $this->assertEquals($groupTwo->id, $service->service_group_id);

        // Group Two show page contains Movable Service, Group One show page does not
        $groupTwoHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.show', $groupTwo->id))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('Movable Service', substr($groupTwoHtml, strpos($groupTwoHtml, '<table')));

        $groupOneHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.show', $groupOne->id))
            ->assertOk()
            ->getContent();
        $this->assertStringNotContainsString('Movable Service', substr($groupOneHtml, strpos($groupOneHtml, '<table')));

        // Reorder Group Two up (before Group One)
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.update-order', $groupTwo->id), ['direction' => 'up'])
            ->assertRedirect();

        $groupOne->refresh();
        $groupTwo->refresh();
        $this->assertTrue($groupTwo->sort_order < $groupOne->sort_order);

        // Deleting Group Two redirects to Manage Groups and unassigns service without deleting it
        $this->actingAs($admin)
            ->delete(route('admin.service-groups.destroy', $groupTwo->id))
            ->assertRedirect(route('admin.service-groups.index'));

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
