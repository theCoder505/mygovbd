<?php

namespace Tests\Feature;

use App\Models\PaymentTransaction;
use App\Models\Service;
use App\Models\ServiceGroup;
use App\Models\ServiceSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_non_admin_cannot_manage_service_groups_or_bulk_complete()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2);

        $group = ServiceGroup::create([
            'name' => 'Identity Group',
            'slug' => 'identity-group',
            'sort_order' => 1,
            'is_active' => true,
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

        $this->actingAs($user)->get(route('admin.service-groups.index'))->assertStatus(403);
        $this->actingAs($user)->get(route('admin.service-groups.create'))->assertStatus(403);
        $this->actingAs($user)->get(route('admin.service-groups.show', $group->id))->assertStatus(403);
        $this->actingAs($user)->get(route('admin.service-groups.ungrouped'))->assertStatus(403);
        $this->actingAs($user)->post(route('admin.service-groups.store'), ['name' => 'Hack Group'])->assertStatus(403);
        $this->actingAs($user)->patch(route('admin.service-groups.update', $group->id), ['name' => 'Hacked'])->assertStatus(403);
        $this->actingAs($user)->patch(route('admin.service-groups.toggle-status', $group->id))->assertStatus(403);
        $this->actingAs($user)->patch(route('admin.service-groups.save-order'), ['ordered_ids' => [$group->id]])->assertStatus(403);
        $this->actingAs($user)->delete(route('admin.service-groups.destroy', $group->id))->assertStatus(403);
        $this->actingAs($user)->patch(route('admin.services.submissions.bulk-complete', $service->id), ['submission_ids' => [1]])->assertStatus(403);
    }

    public function test_admin_manage_groups_hide_unhide_drag_order_and_table_without_group_column()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        // Admin sidebar shows Manage Groups, Create Group, Create Service directly in main menu
        $this->actingAs($admin)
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

        // Create two groups
        $this->actingAs($admin)->post(route('admin.service-groups.store'), [
            'name' => 'Identity Services',
            'redirect_to' => 'index',
        ])->assertRedirect(route('admin.service-groups.index'));

        $this->actingAs($admin)->post(route('admin.service-groups.store'), [
            'name' => 'Travel & Passport',
            'redirect_to' => 'index',
        ])->assertRedirect(route('admin.service-groups.index'));

        $group = ServiceGroup::where('name', 'Identity Services')->firstOrFail();
        $passportGroup = ServiceGroup::where('name', 'Travel & Passport')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $group->id,
            'return_to' => 'group',
            'name' => 'Smart Card Reissue',
            'tagline' => 'Smart NID Card',
            'price' => 100,
            'is_active' => 1,
            'fields' => [['label' => 'NID Number', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect(route('admin.service-groups.show', $group->id));

        // Create without return_to still redirects to dedicated group manage page
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $passportGroup->id,
            'name' => 'E-Passport Check',
            'tagline' => 'Passport Status',
            'price' => 75,
            'is_active' => 1,
            'fields' => [['label' => 'Application ID', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect(route('admin.service-groups.show', $passportGroup->id));

        // /admin/services index page is removed
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.services.index'));
        $this->actingAs($admin)->get('/admin/services')->assertStatus(405);

        // Manage Groups uses drag-and-drop + Save Order (not up/down buttons)
        $manageGroupsHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.index'))
            ->assertOk()
            ->assertSee('group-drag-handle')
            ->assertSee('Save Order')
            ->assertSee(route('admin.service-groups.save-order'))
            ->assertDontSee('btn-move-group-up')
            ->assertDontSee('btn-move-group-down')
            ->getContent();
        $this->assertStringNotContainsString('servicesTableBody', $manageGroupsHtml);

        // Save reordered groups via drag-and-drop Save Order endpoint (Passport before Identity)
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.save-order'), [
                'ordered_ids' => [$passportGroup->id, $group->id],
            ])
            ->assertRedirect();

        $group->refresh();
        $passportGroup->refresh();
        $this->assertTrue($passportGroup->sort_order < $group->sort_order);

        // Manage Services inside a group does NOT show Group column or inline group-change select in table,
        // and the sidebar shows "Manage Group" inside each group and highlights the active group
        $groupShowHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.show', $group->id))
            ->assertOk()
            ->assertSee('Manage Group')
            ->getContent();
        $groupTable = substr($groupShowHtml, strpos($groupShowHtml, '<table'));
        $this->assertStringContainsString('Smart Card Reissue', $groupTable);
        $this->assertStringNotContainsString('E-Passport Check', $groupTable);
        $this->assertStringNotContainsString('<th>Group</th>', $groupTable);
        $this->assertStringNotContainsString('name="service_group_id"', $groupTable);

        // Active group in admin sidebar is highlighted (active) and expanded (show) with active Manage Group link
        $this->assertMatchesRegularExpression(
            '/<a class="nav-link active"[^>]*data-target="#submenu-service-group-' . $group->id . '"[^>]*>\s*<i class="fas fa-fw fa-folder"><\/i>\s*Identity Services/s',
            $groupShowHtml
        );
        $this->assertStringContainsString('id="submenu-service-group-' . $group->id . '"', $groupShowHtml);
        $this->assertMatchesRegularExpression(
            '/id="submenu-service-group-' . $group->id . '"\s+class="collapse submenu show"/s',
            $groupShowHtml
        );
        $this->assertMatchesRegularExpression(
            '/<a class="nav-link active"\s+href="' . preg_quote(route('admin.service-groups.show', $group->id), '/') . '">\s*<i class="fas fa-fw fa-sliders-h"><\/i>\s*Manage Group/s',
            $groupShowHtml
        );
        // Non-active group is not highlighted
        $this->assertMatchesRegularExpression(
            '/<a class="nav-link "\s+href="#"[^>]*data-target="#submenu-service-group-' . $passportGroup->id . '"/s',
            $groupShowHtml
        );

        // Regular user does not see "Manage Group" in sidebar, and active group is highlighted when viewing a service
        $nidService = Service::where('name', 'Smart Card Reissue')->firstOrFail();
        $userServiceHtml = $this->actingAs($user)
            ->get(route('services.show', $nidService->slug))
            ->assertOk()
            ->assertDontSee('Manage Group')
            ->getContent();
        $this->assertMatchesRegularExpression(
            '/<a class="nav-link active"[^>]*data-target="#submenu-service-group-' . $group->id . '"[^>]*>\s*<i class="fas fa-fw fa-folder"><\/i>\s*Identity Services/s',
            $userServiceHtml
        );
        $this->assertMatchesRegularExpression(
            '/id="submenu-service-group-' . $group->id . '"\s+class="collapse submenu show"/s',
            $userServiceHtml
        );

        // User sees both visible groups in order (in sidebar) and does not see service group cards in dashboard body
        $userHtml = $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Identity Services')
            ->assertSee('Travel &amp; Passport', false)
            ->assertDontSee('Apply / View Results')
            ->assertDontSee('Other Services')
            ->assertDontSee('Available Services')
            ->getContent();
        $this->assertTrue(strpos($userHtml, 'Travel &amp; Passport') < strpos($userHtml, 'Identity Services'));

        // Admin hides Identity Services group -> hidden from user sidebar & user dashboard
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.toggle-status', $group->id))
            ->assertRedirect();

        $group->refresh();
        $this->assertFalse($group->is_active);
        $this->flushSession();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertDontSee('Identity Services')
            ->assertDontSee('Smart NID Card')
            ->assertDontSee('Smart Card Reissue')
            ->assertSee('Travel &amp; Passport', false);

        // Admin still sees hidden group with Hidden badge and can unhide it
        $this->actingAs($admin)
            ->get(route('admin.service-groups.index'))
            ->assertOk()
            ->assertSee('Identity Services')
            ->assertSee('Hidden');

        $this->actingAs($admin)
            ->patch(route('admin.service-groups.toggle-status', $group->id))
            ->assertRedirect();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Identity Services')
            ->assertSee('Smart NID Card')
            ->assertDontSee('Smart Card Reissue');

        // Rename group
        $this->actingAs($admin)
            ->patch(route('admin.service-groups.update', $group->id), ['name' => 'National ID Portal'])
            ->assertRedirect();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('National ID Portal')
            ->assertDontSee('Identity Services');
    }

    public function test_result_copy_form_data_status_lifecycle_and_bulk_complete()
    {
        Storage::fake('public');
        $admin = $this->createUser(1);
        $user1 = $this->createUser(2, 500);
        $user2 = $this->createUser(2, 500);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Profile Verification',
            'price' => 50,
            'is_active' => 1,
            'fields' => [
                ['label' => 'Name', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Email', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Phone', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Image', 'type' => 'image', 'is_required' => 1],
            ],
        ])->assertRedirect();

        $service = Service::where('name', 'Profile Verification')->firstOrFail();

        $photo = UploadedFile::fake()->image('alfred-photo.png', 100, 100)->size(50);

        // User 1 submits -> starts as Pending
        $this->actingAs($user1)->post(route('services.submit', $service->slug), [
            'fields' => [
                'name' => 'Alfred',
                'email' => 'alfred@gmail.com',
                'phone' => '01234567891',
                'image' => $photo,
            ],
        ])->assertRedirect();

        $sub1 = ServiceSubmission::where('service_id', $service->id)->firstOrFail();
        $this->assertEquals('Pending', $sub1->status);

        $imagePathEntry = collect($sub1->form_data)->firstWhere('field_key', 'image')['value'];
        $expectedImageUrl = service_media_url($imagePathEntry);

        // Admin opens result page -> status automatically becomes 'In Review' and Copy Form Data has full text + file path URL
        $showHtml = $this->actingAs($admin)
            ->get(route('admin.services.submissions.show', [$service->id, $sub1->id]))
            ->assertOk()
            ->assertSee('Copy Form Data')
            ->assertSee('In Review')
            ->assertDontSee('alfred-photo.png')
            ->getContent();

        $sub1->refresh();
        $this->assertEquals('In Review', $sub1->status);

        $expectedCopyBlock = "Name: Alfred\nEmail: alfred@gmail.com\nPhone: 01234567891\nImage: {$expectedImageUrl}";
        $this->assertStringContainsString($expectedCopyBlock, $showHtml);

        // Status dropdown defaults to 'Completed' when opened in In Review so clicking Save & Update Result completes it
        $this->assertMatchesRegularExpression('/<option value="Completed"\s+selected>/i', $showHtml);

        // Admin clicks Save & Update Result with Completed
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $sub1->id]), [
            'status' => 'Completed',
            'admin_note' => 'Verified',
        ])->assertRedirect();

        $sub1->refresh();
        $this->assertEquals('Completed', $sub1->status);

        // Create two more submissions and one cancelled submission for bulk-complete test
        $photo2 = UploadedFile::fake()->image('u2.png', 100, 100)->size(50);
        $photo3 = UploadedFile::fake()->image('u3.png', 100, 100)->size(50);
        $photo4 = UploadedFile::fake()->image('u4.png', 100, 100)->size(50);

        $this->actingAs($user2)->post(route('services.submit', $service->slug), [
            'fields' => ['name' => 'Bob', 'email' => 'bob@example.com', 'phone' => '01911111111', 'image' => $photo2],
        ])->assertRedirect();
        $this->actingAs($user2)->post(route('services.submit', $service->slug), [
            'fields' => ['name' => 'Carol', 'email' => 'carol@example.com', 'phone' => '01922222222', 'image' => $photo3],
        ])->assertRedirect();
        $this->actingAs($user2)->post(route('services.submit', $service->slug), [
            'fields' => ['name' => 'Dave', 'email' => 'dave@example.com', 'phone' => '01933333333', 'image' => $photo4],
        ])->assertRedirect();

        $subs = ServiceSubmission::where('service_id', $service->id)->where('user_id', $user2->id)->orderBy('id')->get();
        $subBob = $subs[0];
        $subCarol = $subs[1];
        $subDave = $subs[2];

        // Cancel Dave's submission
        $this->actingAs($admin)->patch(route('admin.services.submissions.cancel', [$service->id, $subDave->id]))->assertRedirect();

        // Bulk complete Bob, Carol, and Dave (Dave should remain Cancelled)
        $this->actingAs($admin)
            ->get(route('admin.services.submissions', $service->id))
            ->assertOk()
            ->assertSee('Mark Selected Completed');

        $this->actingAs($admin)
            ->patch(route('admin.services.submissions.bulk-complete', $service->id), [
                'submission_ids' => [$subBob->id, $subCarol->id, $subDave->id],
            ])
            ->assertRedirect();

        $subBob->refresh();
        $subCarol->refresh();
        $subDave->refresh();

        $this->assertEquals('Completed', $subBob->status);
        $this->assertEquals('Completed', $subCarol->status);
        $this->assertEquals('Cancelled', $subDave->status);
    }

    public function test_service_group_and_service_icons_modal_image_upload_and_delete_from_manage_group_page()
    {
        Storage::fake('public');
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 200);

        // 1. Admin pages include the Font Awesome icon picker modal & Select Icon controls
        $this->actingAs($admin)
            ->get(route('admin.service-groups.create'))
            ->assertOk()
            ->assertSee('faIconPickerModal')
            ->assertSee('Select Icon')
            ->assertSee('Upload Image');

        $this->actingAs($admin)
            ->get(route('admin.services.create'))
            ->assertOk()
            ->assertSee('faIconPickerModal')
            ->assertSee('Select Icon')
            ->assertSee('Upload Image');

        // 2. Creating a group without specifying an icon saves the default group icon ('fas fa-folder')
        $this->actingAs($admin)->post(route('admin.service-groups.store'), [
            'name' => 'Default Icon Group',
            'redirect_to' => 'index',
        ])->assertRedirect(route('admin.service-groups.index'));

        $defaultGroup = ServiceGroup::where('name', 'Default Icon Group')->firstOrFail();
        $this->assertSame(ServiceGroup::DEFAULT_ICON_CLASS, $defaultGroup->icon_class);
        $this->assertNull($defaultGroup->icon_path);

        // 3. Creating a group with a custom Font Awesome icon
        $this->actingAs($admin)->post(route('admin.service-groups.store'), [
            'name' => 'Passport Desk',
            'icon_class' => 'fas fa-passport',
            'redirect_to' => 'index',
        ])->assertRedirect(route('admin.service-groups.index'));

        $passportGroup = ServiceGroup::where('name', 'Passport Desk')->firstOrFail();
        $this->assertSame('fas fa-passport', $passportGroup->icon_class);
        $this->assertNull($passportGroup->icon_path);

        // Manage Groups and Manage Group pages render the custom FA icon and icon picker modal
        $this->actingAs($admin)
            ->get(route('admin.service-groups.index'))
            ->assertOk()
            ->assertSee('faIconPickerModal')
            ->assertSee('fas fa-passport');

        $manageGroupHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.show', $passportGroup->id))
            ->assertOk()
            ->assertSee('faIconPickerModal')
            ->assertSee('fas fa-passport')
            ->assertSee('Delete Group')
            ->assertSee('id="deleteGroupModal"', false)
            ->assertSee('action="' . route('admin.service-groups.destroy', $passportGroup->id) . '"', false)
            ->getContent();
        $this->assertStringContainsString('fas fa-fw fa-passport', $manageGroupHtml);

        // 4. Updating group icon to an uploaded image stores it and serves via service.media
        $groupImg = UploadedFile::fake()->image('group-badge.png', 80, 80)->size(60);
        $this->actingAs($admin)->patch(route('admin.service-groups.update', $passportGroup->id), [
            'icon' => $groupImg,
            'icon_class' => 'fas fa-passport',
        ])->assertRedirect();

        $passportGroup->refresh();
        $oldGroupIconPath = $passportGroup->icon_path;
        $this->assertNotNull($oldGroupIconPath);
        Storage::disk('public')->assertExists($oldGroupIconPath);

        $this->actingAs($user)
            ->get(service_media_url($oldGroupIconPath))
            ->assertOk();

        // 5. Creating a service with default icon, then custom FA icon, then image, then switching back to FA icon
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $passportGroup->id,
            'name' => 'Visa Check',
            'price' => 40,
            'is_active' => 1,
            'fields' => [['label' => 'Passport No', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $defaultSvc = Service::where('name', 'Visa Check')->firstOrFail();
        $this->assertSame(Service::DEFAULT_ICON_CLASS, $defaultSvc->icon_class);
        $this->assertNull($defaultSvc->icon_path);

        // Create service with custom FA icon
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'service_group_id' => $passportGroup->id,
            'name' => 'E-Passport Renewal',
            'icon_class' => 'fas fa-id-card',
            'price' => 60,
            'is_active' => 1,
            'fields' => [['label' => 'NID', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $faSvc = Service::where('name', 'E-Passport Renewal')->firstOrFail();
        $this->assertSame('fas fa-id-card', $faSvc->icon_class);
        $this->assertNull($faSvc->icon_path);

        // User dashboard shows group image & service FA icon
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee(service_media_url($oldGroupIconPath))
            ->assertSee('fas fa-id-card');

        // Upload image to service, then switch back to FA icon (removes old image from storage)
        $svcImg = UploadedFile::fake()->image('svc-logo.png', 80, 80)->size(60);
        $this->actingAs($admin)->put(route('admin.services.update', $faSvc->id), [
            'service_group_id' => $passportGroup->id,
            'name' => 'E-Passport Renewal',
            'price' => 60,
            'is_active' => 1,
            'icon' => $svcImg,
            'icon_class' => 'fas fa-id-card',
            'fields' => [['id' => $faSvc->fields()->first()->id, 'label' => 'NID', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $faSvc->refresh();
        $oldSvcImg = $faSvc->icon_path;
        $this->assertNotNull($oldSvcImg);
        Storage::disk('public')->assertExists($oldSvcImg);

        $this->actingAs($admin)->put(route('admin.services.update', $faSvc->id), [
            'service_group_id' => $passportGroup->id,
            'name' => 'E-Passport Renewal',
            'price' => 60,
            'is_active' => 1,
            'remove_icon' => 1,
            'icon_class' => 'fas fa-globe',
            'fields' => [['id' => $faSvc->fields()->first()->id, 'label' => 'NID', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $faSvc->refresh();
        $this->assertNull($faSvc->icon_path);
        $this->assertSame('fas fa-globe', $faSvc->icon_class);
        Storage::disk('public')->assertMissing($oldSvcImg);

        // 6. Deleting the group from Manage Group page removes the group, cleans up its icon image, and ungroups services
        $this->actingAs($admin)
            ->delete(route('admin.service-groups.destroy', $passportGroup->id))
            ->assertRedirect(route('admin.service-groups.index'));

        $this->assertDatabaseMissing('service_groups', ['id' => $passportGroup->id]);
        Storage::disk('public')->assertMissing($oldGroupIconPath);
        $faSvc->refresh();
        $defaultSvc->refresh();
        $this->assertNull($faSvc->service_group_id);
        $this->assertNull($defaultSvc->service_group_id);
    }
}
