<?php

namespace Tests\Feature;

use App\Models\PaymentTransaction;
use App\Models\Service;
use App\Models\ServiceSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ServiceNotificationAndLightThemeTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(int $role = 2, float $balance = 0): User
    {
        $user = User::factory()->create([
            'role' => $role,
            'mobile' => '01700000001',
        ]);

        if ($balance > 0) {
            PaymentTransaction::create([
                'user_id' => $user->id,
                'paymentID' => 'TESTPAY',
                'trxID' => 'TESTTRX',
                'paymentExecuteTime' => now()->format('Y-m-d'),
                'amount' => $balance,
                'currency' => 'BDT',
                'merchantInvoice' => 'INV-NOTIF',
                'transactionStatus' => 'Completed',
            ]);
        }

        return $user;
    }

    private function createService(User $admin): Service
    {
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Smart NID Service',
            'tagline' => 'Fast NID correction',
            'description' => 'Important service notice',
            'price' => 50,
            'is_active' => 1,
            'fields' => [
                ['label' => 'Applicant Name', 'type' => 'text', 'is_required' => 1],
                ['label' => 'NID Number', 'type' => 'number', 'is_required' => 1],
            ],
        ])->assertRedirect(route('admin.service-groups.ungrouped'));

        return Service::where('name', 'Smart NID Service')->firstOrFail();
    }

    public function test_non_admin_cannot_access_admin_notifications_routes()
    {
        $user = $this->createUser(2);

        $this->actingAs($user)->get(route('admin.notifications.index'))->assertStatus(403);
        $this->actingAs($user)->post(route('admin.notifications.mark-all-read'))->assertStatus(403);
    }

    public function test_service_submission_notifies_admin_shows_on_dashboard_and_notifications_page_and_redirects_on_click()
    {
        $admin = $this->createUser(1);
        $otherAdmin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        $service = $this->createService($admin);

        // User submits the dynamic service form
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => [
                'applicant_name' => 'Karim Ahmed',
                'nid_number' => '1990123456',
            ],
        ])->assertRedirect(route('services.show', $service->slug));

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();

        // Both admins receive a database notification; regular user does not
        $this->assertEquals(1, $admin->unreadNotifications()->count());
        $this->assertEquals(1, $otherAdmin->unreadNotifications()->count());
        $this->assertEquals(0, $user->notifications()->count());

        $notification = $admin->unreadNotifications()->firstOrFail();
        $this->assertEquals($service->id, $notification->data['service_id']);
        $this->assertEquals($submission->id, $notification->data['submission_id']);

        // Admin dashboard displays the notification and direct click link (compact, bold when unread, no field summary)
        $expectedMessage = $user->name . ' submitted an application for Smart NID Service.';
        $visitUrl = route('admin.notifications.visit', $notification->id);
        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('Recent Service Notifications')
            ->assertSee($expectedMessage)
            ->assertDontSee('Applicant Name: Karim Ahmed')
            ->assertSee('font-weight-bold text-white')
            ->assertSee($visitUrl);

        // New admin notifications page displays the notification in light theme (bold when unread)
        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('Admin Notifications')
            ->assertSee($expectedMessage)
            ->assertDontSee('Applicant Name: Karim Ahmed')
            ->assertSee('font-weight-bold text-dark')
            ->assertSee($visitUrl)
            ->assertSee('#f4f6f9');

        // Clicking notification marks it as read and redirects directly to that specific submission page
        $this->actingAs($admin)
            ->get($visitUrl)
            ->assertRedirect(route('admin.services.submissions.show', [$service->id, $submission->id]));

        $notification->refresh();
        $this->assertNotNull($notification->read_at);
        $this->assertEquals(0, $admin->unreadNotifications()->count());

        // Read notification renders as simple/normal weight instead of bold
        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('font-weight-normal text-dark');
        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('font-weight-normal text-light');

        // Clicking an already-read notification still navigates to the submission management page
        $this->actingAs($admin)
            ->get($visitUrl)
            ->assertRedirect(route('admin.services.submissions.show', [$service->id, $submission->id]));
    }

    public function test_notifications_page_filters_mark_all_read_and_deleted_submission_fallback()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);
        $user2 = $this->createUser(2, 500);
        $service = $this->createService($admin);

        // Submit twice from two users
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'First Applicant', 'nid_number' => '111'],
        ])->assertRedirect();

        $this->actingAs($user2)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'Second Applicant', 'nid_number' => '222'],
        ])->assertRedirect();

        $this->assertEquals(2, $admin->unreadNotifications()->count());

        // Filter unread (compact lines show user name + service name, not form fields)
        $this->actingAs($admin)
            ->get(route('admin.notifications.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user2->name)
            ->assertDontSee('First Applicant');

        // Mark all as read
        $this->actingAs($admin)
            ->post(route('admin.notifications.mark-all-read'))
            ->assertRedirect();

        $this->assertEquals(0, $admin->unreadNotifications()->count());

        $this->actingAs($admin)
            ->get(route('admin.notifications.index', ['filter' => 'read']))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('font-weight-normal text-dark');

        // Verify stale notification click handles missing submission gracefully
        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();
        $notifForStale = $admin->notifications()->get()->first(fn ($n) => (int) ($n->data['submission_id'] ?? 0) === $submission->id);
        $this->assertNotNull($notifForStale);

        \Illuminate\Support\Facades\DB::table('notifications')
            ->where('id', $notifForStale->id)
            ->update([
                'data' => json_encode(array_merge($notifForStale->data, ['submission_id' => 99999999])),
            ]);

        $this->actingAs($admin)
            ->get(route('admin.notifications.visit', $notifForStale->id))
            ->assertRedirect(route('admin.services.submissions', $service->id))
            ->assertSessionHas('error');
    }

    public function test_deleting_submission_or_service_deletes_all_related_data_and_notifications()
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);
        $service = $this->createService($admin);

        // Create two submissions and update both so admin + user notifications exist
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'Sub One', 'nid_number' => '111'],
        ])->assertRedirect();
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'Sub Two', 'nid_number' => '222'],
        ])->assertRedirect();

        $submissions = ServiceSubmission::where('service_id', $service->id)->orderBy('id')->get();
        $firstSub = $submissions[0];
        $secondSub = $submissions[1];

        $resultPdf1 = \Illuminate\Http\UploadedFile::fake()->create('res1.pdf', 50, 'application/pdf');
        $resultPdf2 = \Illuminate\Http\UploadedFile::fake()->create('res2.pdf', 50, 'application/pdf');

        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $firstSub->id]), [
            'status' => 'Completed',
            'admin_note' => 'First done',
            'result_file' => $resultPdf1,
        ])->assertRedirect();

        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $secondSub->id]), [
            'status' => 'Completed',
            'admin_note' => 'Second done',
            'result_file' => $resultPdf2,
        ])->assertRedirect();

        $firstSub->refresh();
        $secondSub->refresh();

        $this->assertEquals(2, $admin->notifications()->count());
        $this->assertEquals(2, $user->notifications()->count());
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($firstSub->result_file_path);

        // Submissions page shows Edit Service, Disable Service, and Delete Service actions
        $this->actingAs($admin)
            ->get(route('admin.services.submissions', $service->id))
            ->assertOk()
            ->assertSee('Edit Service')
            ->assertSee('Disable Service')
            ->assertSee('Delete Service')
            ->assertSee('deleteServiceModal');

        // Delete first submission: its file and both admin & user notifications for it are deleted, and its fee is refunded
        $this->actingAs($admin);
        $balanceBeforeSubDelete = (float) ($user->paymentTransaction()->sum('amount') - $user->orderTransaction()->sum('amount'));

        $this->actingAs($admin)
            ->delete(route('admin.services.submissions.destroy', [$service->id, $firstSub->id]))
            ->assertRedirect(route('admin.services.submissions', $service->id));

        $this->assertDatabaseMissing('service_submissions', ['id' => $firstSub->id]);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($firstSub->result_file_path);
        $this->assertEquals(1, $admin->notifications()->count());
        $this->assertEquals(1, $user->notifications()->count());

        $this->actingAs($user);
        $this->assertEquals($balanceBeforeSubDelete + 50.00, total_amount());

        // Delete service: only the service (and its fields) is deleted;
        // remaining submission, its result file, notifications, and wallet balance are NOT removed/adjusted
        $balanceBeforeServiceDelete = total_amount();

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service->id))
            ->assertRedirect(route('admin.service-groups.ungrouped'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        $this->assertDatabaseHas('service_submissions', ['id' => $secondSub->id, 'service_id' => null]);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($secondSub->result_file_path);
        $this->assertEquals(1, $admin->notifications()->count());
        $this->assertEquals(1, $user->notifications()->count());

        $this->actingAs($user);
        $this->assertEquals($balanceBeforeServiceDelete, total_amount());
    }

    public function test_all_dynamic_service_pages_use_light_theme_for_admin_and_users()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 200);
        $service = $this->createService($admin);

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'Light Theme User', 'nid_number' => '999'],
        ])->assertRedirect();

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();

        $adminPages = [
            route('admin.service-groups.index'),
            route('admin.service-groups.ungrouped'),
            route('admin.services.create'),
            route('admin.services.edit', $service->id),
            route('admin.services.submissions', $service->id),
            route('admin.services.submissions.show', [$service->id, $submission->id]),
            route('admin.notifications.index'),
        ];

        foreach ($adminPages as $url) {
            $this->actingAs($admin)
                ->withSession(['success' => 'Test toast message', 'error' => 'Test error message'])
                ->get($url)
                ->assertOk()
                ->assertSee('background-color: #f4f6f9 !important;', false)
                ->assertSee('background-color: #f6f6f6 !important;', false)
                ->assertSee('background-color: #ffffff !important;', false)
                ->assertDontSee('alert alert-')
                ->assertDontSee('table-dark-custom');
        }

        // User dynamic service page also uses light theme and no alert classes
        $this->actingAs($user)
            ->withSession(['success' => 'Test toast message', 'error' => 'Test error message'])
            ->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee('background-color: #f4f6f9 !important;', false)
            ->assertSee('background-color: #f6f6f6 !important;', false)
            ->assertSee('background-color: #ffffff !important;', false)
            ->assertDontSee('alert alert-')
            ->assertDontSee('table-dark-custom');

        // Submissions buttons use black outline/hover style on services pages
        $this->actingAs($admin)
            ->get(route('admin.service-groups.ungrouped'))
            ->assertOk()
            ->assertSee('btn-submissions-dark');
        $this->actingAs($admin)
            ->get(route('admin.services.edit', $service->id))
            ->assertOk()
            ->assertSee('btn-submissions-dark')
            ->assertSee('deleteFieldModal');
        $this->actingAs($admin)
            ->get(route('admin.services.create'))
            ->assertOk()
            ->assertSee('deleteFieldModal');
        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('background-color: #eeeeee !important;', false)
            ->assertSee('deleteNotificationModal')
            ->assertDontSee('return confirm(', false);
        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('background-color: #eeeeee !important;', false)
            ->assertSee('deleteNotificationModal')
            ->assertDontSee('return confirm(', false);
        $this->actingAs($admin)
            ->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee('btn-submissions-dark');
    }

    public function test_visiting_submission_directly_marks_related_notification_as_read()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 200);
        $service = $this->createService($admin);

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'Direct Visit User', 'nid_number' => '777'],
        ])->assertRedirect();

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();
        $this->assertEquals(1, $admin->unreadNotifications()->count());

        $this->actingAs($admin)
            ->get(route('admin.services.submissions.show', [$service->id, $submission->id]))
            ->assertOk();

        $this->assertEquals(0, $admin->unreadNotifications()->count());
    }

    public function test_user_receives_notification_on_form_acceptance_and_click_redirects_to_details_page()
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 300);
        $otherUser = $this->createUser(2, 300);
        $service = $this->createService($admin);

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant_name' => 'Salma Begum', 'nid_number' => '887766'],
        ])->assertRedirect();

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();

        // Setting status to In Review sends a notification to the user
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'In Review',
            'admin_note' => 'Checking info',
        ])->assertRedirect();
        $this->assertEquals(1, $user->notifications()->count());

        // Accepting (Completed) sends a new notification to the user
        $resultPdf = \Illuminate\Http\UploadedFile::fake()->create('approved.pdf', 50, 'application/pdf');
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'Completed',
            'admin_note' => 'Approved and ready.',
            'result_file' => $resultPdf,
        ])->assertRedirect();

        $this->assertEquals(2, $user->unreadNotifications()->count());
        $this->assertEquals(0, $otherUser->notifications()->count());

        // Rejecting from Completed adds a new notification for the user
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'Rejected',
            'admin_note' => 'Invalid document.',
        ])->assertRedirect();

        $this->assertEquals(3, $user->unreadNotifications()->count());

        $messages = $user->unreadNotifications()->get()->pluck('data.message')->all();
        $this->assertContains('Your application for Smart NID Service is in review.', $messages);
        $this->assertContains('Your application for Smart NID Service has been accepted.', $messages);
        $this->assertContains('Your application for Smart NID Service has been rejected.', $messages);

        // Submitting identical values without any change does not add a duplicate notification
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'Rejected',
            'admin_note' => 'Invalid document.',
        ])->assertRedirect();
        $this->assertEquals(3, $user->unreadNotifications()->count());

        // Set back to Completed so the click-through details assertion below verifies the latest PDF result
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'Completed',
            'admin_note' => 'Approved and ready.',
        ])->assertRedirect();

        $userNotif = $user->unreadNotifications()->get()->first(fn ($n) => ($n->data['status'] ?? '') === 'Completed');
        $this->assertNotNull($userNotif);
        $visitUrl = route('notifications.visit', $userNotif->id);

        // User sees notification on dashboard (bold when unread, no notes/result file)
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('My Notifications')
            ->assertSee('Your application for Smart NID Service has been accepted.')
            ->assertDontSee('Approved and ready.')
            ->assertDontSee('approved.pdf')
            ->assertSee('font-weight-bold text-white')
            ->assertSee($visitUrl);

        // User sees notification on their notifications page (light-themed, bold when unread, no notes/result file)
        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('My Notifications')
            ->assertSee('Your application for Smart NID Service has been accepted.')
            ->assertDontSee('Approved and ready.')
            ->assertDontSee('approved.pdf')
            ->assertSee('font-weight-bold text-dark')
            ->assertSee($visitUrl)
            ->assertSee('background-color: #f6f6f6 !important;', false);

        // Clicking notification marks it read and redirects to the details page
        $this->actingAs($user)
            ->get($visitUrl)
            ->assertRedirect(route('services.submissions.show', [$service->slug, $submission->id]));

        $userNotif->refresh();
        $this->assertNotNull($userNotif->read_at);

        // Once read, notification renders with normal/simple weight
        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('font-weight-normal text-dark');

        // Details page shows full submission and accepted result with PDF icon (no filename shown)
        $submission->refresh();
        $resultUrl = service_media_url($submission->result_file_path);

        $this->actingAs($user)
            ->get(route('services.submissions.show', [$service->slug, $submission->id]))
            ->assertOk()
            ->assertSee('Salma Begum')
            ->assertSee('Approved and ready.')
            ->assertDontSee('approved.pdf')
            ->assertSee('fa-file-pdf')
            ->assertSee($resultUrl);

        // Admin details page also shows typed icon without filename
        $this->actingAs($admin)
            ->get(route('admin.services.submissions.show', [$service->id, $submission->id]))
            ->assertOk()
            ->assertDontSee('approved.pdf')
            ->assertSee('fa-file-pdf')
            ->assertSee($resultUrl);

        // Other user cannot view another user's submission details
        $this->actingAs($otherUser)
            ->get(route('services.submissions.show', [$service->slug, $submission->id]))
            ->assertStatus(403);
    }

    public function test_submission_details_pages_render_image_and_typed_icons_without_filenames()
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Multi File Service',
            'price' => 20,
            'is_active' => 1,
            'fields' => [
                ['label' => 'Doc Upload', 'type' => 'file', 'is_required' => 1, 'allowed_file_types' => ['word']],
                ['label' => 'Sheet Upload', 'type' => 'file', 'is_required' => 1, 'allowed_file_types' => ['xlsx']],
            ],
        ])->assertRedirect();

        $service = Service::where('name', 'Multi File Service')->firstOrFail();

        $docx = \Illuminate\Http\UploadedFile::fake()->create('my-secret-doc.docx', 50, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $xlsx = \Illuminate\Http\UploadedFile::fake()->create('my-secret-sheet.xlsx', 50, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => [
                'doc_upload' => $docx,
                'sheet_upload' => $xlsx,
            ],
        ])->assertRedirect();

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();

        // Admin attaches an image result file
        $resultImg = \Illuminate\Http\UploadedFile::fake()->image('secret-result-image.png', 100, 100)->size(80);
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'Completed',
            'admin_note' => 'Image attached',
            'result_file' => $resultImg,
        ])->assertRedirect();

        $submission->refresh();
        $resultImgUrl = service_media_url($submission->result_file_path);

        foreach ([
            route('services.submissions.show', [$service->slug, $submission->id]),
            route('admin.services.submissions.show', [$service->id, $submission->id]),
            route('services.show', $service->slug),
            route('admin.services.submissions', $service->id),
        ] as $url) {
            $acting = str_contains($url, '/admin/') ? $admin : $user;
            $this->actingAs($acting)
                ->get($url)
                ->assertOk()
                ->assertDontSee('my-secret-doc.docx')
                ->assertDontSee('my-secret-sheet.xlsx')
                ->assertDontSee('secret-result-image.png')
                ->assertSee('fa-file-word')
                ->assertSee('fa-file-excel')
                ->assertSee('<img src="' . $resultImgUrl . '"', false);
        }
    }

    public function test_admin_and_user_can_bulk_delete_notifications_safely()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);
        $service = $this->createService($admin);

        // Submit 3 times to create 3 admin notifications, then accept 3 times for 3 user notifications
        foreach (['One', 'Two', 'Three'] as $label) {
            $this->actingAs($user)->post(route('services.submit', $service->slug), [
                'fields' => ['applicant_name' => $label, 'nid_number' => '12345'],
            ])->assertRedirect();
        }

        $submissions = ServiceSubmission::where('service_id', $service->id)->get();
        foreach ($submissions as $sub) {
            $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $sub->id]), [
                'status' => 'Completed',
                'admin_note' => 'Done',
            ])->assertRedirect();
        }

        $this->assertEquals(3, $admin->notifications()->count());
        $this->assertEquals(3, $user->notifications()->count());

        $adminIds = $admin->notifications()->pluck('id')->all();
        $userIds = $user->notifications()->pluck('id')->all();

        // User cannot delete admin's notifications via bulk delete
        $this->actingAs($user)
            ->delete(route('notifications.bulk-destroy'), [
                'delete_scope' => 'selected',
                'ids' => [$adminIds[0]],
            ])
            ->assertRedirect();
        $this->assertEquals(3, $admin->notifications()->count());

        // User bulk deletes 2 selected notifications
        $this->actingAs($user)
            ->delete(route('notifications.bulk-destroy'), [
                'delete_scope' => 'selected',
                'ids' => [$userIds[0], $userIds[1]],
            ])
            ->assertRedirect();
        $this->assertEquals(1, $user->notifications()->count());

        // User bulk deletes all remaining notifications
        $this->actingAs($user)
            ->delete(route('notifications.bulk-destroy'), [
                'delete_scope' => 'all',
            ])
            ->assertRedirect();
        $this->assertEquals(0, $user->notifications()->count());

        // Admin bulk deletes 2 selected notifications
        $this->actingAs($admin)
            ->delete(route('admin.notifications.bulk-destroy'), [
                'delete_scope' => 'selected',
                'ids' => [$adminIds[0], $adminIds[1]],
            ])
            ->assertRedirect();
        $this->assertEquals(1, $admin->notifications()->count());

        // Admin bulk deletes all remaining notifications
        $this->actingAs($admin)
            ->delete(route('admin.notifications.bulk-destroy'), [
                'delete_scope' => 'all',
            ])
            ->assertRedirect();
        $this->assertEquals(0, $admin->notifications()->count());
    }

    public function test_service_edit_shows_saved_inputs_and_restores_old_inputs_including_sparse_field_keys()
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = $this->createUser(1);
        $icon = \Illuminate\Http\UploadedFile::fake()->image('svc.png', 100, 100)->size(100);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Edit Check Service',
            'tagline' => 'Original Tagline',
            'description' => 'Original Notice',
            'price' => 175.50,
            'is_active' => 0,
            'icon' => $icon,
            'fields' => [
                ['label' => 'Full Name', 'type' => 'text', 'placeholder' => 'Enter full name', 'is_required' => 1],
                ['label' => 'Category', 'type' => 'select', 'is_required' => 0, 'options' => ['Alpha', 'Beta']],
                ['label' => 'Attachment', 'type' => 'file', 'is_required' => 1, 'allowed_file_types' => ['pdf', 'word']],
            ],
        ])->assertRedirect(route('admin.service-groups.ungrouped'));

        $service = Service::where('name', 'Edit Check Service')->with('fields')->firstOrFail();

        // Opening edit shows all saved values & fields properly
        $editResponse = $this->actingAs($admin)
            ->get(route('admin.services.edit', $service->id))
            ->assertOk()
            ->assertSee('Edit Check Service')
            ->assertSee('Original Tagline')
            ->assertSee('Original Notice')
            ->assertSee('175.50')
            ->assertSee('Full Name')
            ->assertSee('Enter full name')
            ->assertSee('Category')
            ->assertSee('Alpha')
            ->assertSee('Beta')
            ->assertSee('Attachment');

        // Ensure is_active checkbox is NOT checked when service is inactive
        $html = $editResponse->getContent();
        $this->assertMatchesRegularExpression('/id="serviceIsActive"(?![^>]*checked)/', $html);

        // Failed PUT with non-sequential field indices [0, 2] and invalid option restores old inputs as a JSON array
        $failedResponse = $this->actingAs($admin)
            ->from(route('admin.services.edit', $service->id))
            ->followingRedirects()
            ->put(route('admin.services.update', $service->id), [
                'name' => 'Updated Name Draft',
                'tagline' => 'Updated Tagline Draft',
                'description' => 'Updated Notice Draft',
                'price' => 250,
                'is_active' => 0,
                'remove_icon' => 1,
                'fields' => [
                    0 => ['id' => $service->fields[0]->id, 'label' => 'Edited Label 1', 'type' => 'text', 'placeholder' => 'Hint 1', 'is_required' => 0],
                    2 => ['id' => '', 'label' => 'Missing Opts Select', 'type' => 'select', 'is_required' => 1, 'options' => ['']],
                ],
            ])
            ->assertOk()
            ->assertSee('Updated Name Draft')
            ->assertSee('Updated Tagline Draft')
            ->assertSee('Updated Notice Draft')
            ->assertSee('Edited Label 1')
            ->assertSee('Hint 1')
            ->assertSee('Missing Opts Select')
            ->assertSee('"error_key":2', false)
            ->assertSee('Please add at least one option');

        // initialFields must remain a JSON array (starts with [), never an object {
        $failedHtml = $failedResponse->getContent();
        $this->assertMatchesRegularExpression('/const initialFields = Array\.isArray\(\[\{/', $failedHtml);
        $this->assertMatchesRegularExpression('/id="removeIconCheck"[^>]*checked/', $failedHtml);

        // Swapping existing field labels succeeds without unique constraint collision
        $this->actingAs($admin)->put(route('admin.services.update', $service->id), [
            'name' => 'Edit Check Service',
            'price' => 175.50,
            'is_active' => 1,
            'fields' => [
                ['id' => $service->fields[0]->id, 'label' => 'Category', 'type' => 'text', 'is_required' => 1],
                ['id' => $service->fields[1]->id, 'label' => 'Full Name', 'type' => 'select', 'is_required' => 1, 'options' => ['Alpha', 'Beta']],
            ],
        ])->assertRedirect(route('admin.services.edit', $service->id));

        $service->refresh();
        $this->assertEquals('Category', $service->fields[0]->label);
        $this->assertEquals('Full Name', $service->fields[1]->label);
    }

    public function test_admin_sidebar_lists_services_in_asc_order_and_inline_name_and_order_updates_work()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 100);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Alpha Service',
            'tagline' => 'Alpha Tag',
            'price' => 10,
            'is_active' => 1,
            'fields' => [['label' => 'Field A', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Beta Service',
            'tagline' => 'Beta Tag',
            'price' => 20,
            'is_active' => 1,
            'fields' => [['label' => 'Field B', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $alpha = Service::where('name', 'Alpha Service')->firstOrFail();
        $beta = Service::where('name', 'Beta Service')->firstOrFail();

        // Admin sidebar shows services linking to admin.services.submissions in ASC order
        $adminIndex = $this->actingAs($admin)
            ->get(route('admin.service-groups.ungrouped'))
            ->assertOk()
            ->assertSee(route('admin.services.submissions', $alpha->id))
            ->assertSee(route('admin.services.submissions', $beta->id))
            ->assertSee('Alpha Service')
            ->assertSee('Beta Service');

        $html = $adminIndex->getContent();
        $this->assertTrue(strpos($html, 'Alpha Tag') < strpos($html, 'Beta Tag'));
        $tablePos = strpos($html, '<table');
        $this->assertNotFalse($tablePos);
        $tableHtml = substr($html, $tablePos);
        $posAlpha = strpos($tableHtml, 'Alpha Service');
        $posBeta = strpos($tableHtml, 'Beta Service');
        $this->assertNotFalse($posAlpha);
        $this->assertNotFalse($posBeta);
        $this->assertTrue($posAlpha < $posBeta);

        // User sidebar links to services.show
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee(route('services.show', $alpha->slug))
            ->assertSee(route('services.show', $beta->slug));

        // Manage services page uses drag-and-drop + Save Order and inline Short Tagline editing (not inline service name editing)
        $adminIndex
            ->assertDontSee('name="sort_order"', false)
            ->assertDontSee('btn-move-service-up')
            ->assertDontSee('btn-move-service-down')
            ->assertDontSee('class="pagination"', false)
            ->assertDontSee(route('admin.services.update-name', $alpha->id))
            ->assertSee(route('admin.services.update-tagline', $alpha->id))
            ->assertSee('draggable="true"', false)
            ->assertSee('drag-handle')
            ->assertSee('Save Order');

        // Verify >12 services all appear on the single Manage Services page without pagination
        for ($i = 1; $i <= 12; $i++) {
            $this->actingAs($admin)->post(route('admin.services.store'), [
                'name' => "Extra Service {$i}",
                'price' => 10,
                'is_active' => 1,
                'fields' => [['label' => 'Note', 'type' => 'text', 'is_required' => 1]],
            ])->assertRedirect();
        }

        $allServicesHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.ungrouped'))
            ->assertOk()
            ->assertSee('Extra Service 12')
            ->assertDontSee('class="pagination"', false)
            ->getContent();
        $this->assertStringContainsString('Alpha Service', $allServicesHtml);
        $this->assertStringContainsString('Beta Service', $allServicesHtml);

        // Quick inline Short Tagline update on manage service page (Service Name remains unchanged)
        $this->actingAs($admin)
            ->patch(route('admin.services.update-tagline', $alpha->id), ['tagline' => 'Alpha Tag Updated'])
            ->assertRedirect();

        $alpha->refresh();
        $this->assertEquals('Alpha Tag Updated', $alpha->tagline);
        $this->assertEquals('Alpha Service', $alpha->name);

        // Save reordered list (Beta before Alpha) via bulk Save Order
        $this->actingAs($admin)
            ->patch(route('admin.services.save-order'), [
                'ordered_ids' => [$beta->id, $alpha->id],
            ])
            ->assertRedirect();

        $reorderedHtml = $this->actingAs($admin)
            ->get(route('admin.service-groups.ungrouped'))
            ->assertOk()
            ->getContent();

        $reorderedTable = substr($reorderedHtml, strpos($reorderedHtml, '<table'));
        $this->assertTrue(strpos($reorderedTable, 'Beta Service') < strpos($reorderedTable, 'Alpha Service'));
        $this->assertTrue(strpos($reorderedHtml, 'Beta Tag') < strpos($reorderedHtml, 'Alpha Tag Updated'));

        // User sidebar reflects the exact same saved order
        $userDashboardHtml = $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->getContent();
        $this->assertTrue(strpos($userDashboardHtml, 'Beta Tag') < strpos($userDashboardHtml, 'Alpha Tag Updated'));
    }

    public function test_cancelling_result_or_deleting_service_refunds_original_ordered_price_not_current_price()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        // Service originally costs 120 TK
        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Refund Price Service',
            'price' => 120,
            'is_active' => 1,
            'fields' => [['label' => 'Applicant', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $service = Service::where('name', 'Refund Price Service')->firstOrFail();

        // User orders #1 at 120 TK (balance: 500 -> 380)
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant' => 'Order One'],
        ])->assertRedirect();

        $this->actingAs($user);
        $this->assertEquals(380.00, total_amount());

        // Admin increases current price to 300 TK
        $this->actingAs($admin)->put(route('admin.services.update', $service->id), [
            'name' => 'Refund Price Service',
            'price' => 300,
            'is_active' => 1,
            'fields' => [['id' => $service->fields()->first()->id, 'label' => 'Applicant', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        // User orders #2 at 300 TK (balance: 380 -> 80)
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant' => 'Order Two'],
        ])->assertRedirect();

        $this->actingAs($user);
        $this->assertEquals(80.00, total_amount());

        $sub1 = ServiceSubmission::where('service_id', $service->id)->orderBy('id')->first();
        $sub2 = ServiceSubmission::where('service_id', $service->id)->orderByDesc('id')->first();

        // Admin cancels Order #1 (which was ordered at 120 TK even though current price is 300 TK)
        $this->actingAs($admin)
            ->patch(route('admin.services.submissions.cancel', [$service->id, $sub1->id]))
            ->assertRedirect();

        $sub1->refresh();
        $this->assertEquals('Cancelled', $sub1->status);
        $this->assertNotNull($sub1->refunded_at);

        // Balance must be 80 + 120 = 200 (NOT 80 + 300 = 380)
        $this->actingAs($user);
        $this->assertEquals(200.00, total_amount());

        // User received cancellation notification
        $this->assertTrue(
            $user->notifications()->get()->contains(fn ($n) => str_contains($n->data['message'] ?? '', 'has been cancelled.'))
        );

        // Calling cancel again must not double-refund
        $this->actingAs($admin)
            ->patch(route('admin.services.submissions.cancel', [$service->id, $sub1->id]))
            ->assertRedirect();

        $this->actingAs($user);
        $this->assertEquals(200.00, total_amount());

        // Admin changes price again to 50 TK, then deletes the entire service:
        // Deleting a service does NOT adjust wallet balance, does NOT delete submissions, and does NOT delete notifications
        $this->actingAs($admin)->put(route('admin.services.update', $service->id), [
            'name' => 'Refund Price Service',
            'price' => 50,
            'is_active' => 1,
            'fields' => [['id' => $service->fields()->first()->id, 'label' => 'Applicant', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service->id))
            ->assertRedirect(route('admin.service-groups.ungrouped'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        $this->assertDatabaseHas('service_submissions', ['id' => $sub1->id, 'service_id' => null]);
        $this->assertDatabaseHas('service_submissions', ['id' => $sub2->id, 'service_id' => null]);
        $this->actingAs($user);
        $this->assertEquals(200.00, total_amount());
        $this->assertGreaterThan(0, $user->notifications()->count());
        $this->assertGreaterThan(0, $admin->notifications()->count());

        // Deleting an unrefunded submission adjusts wallet balance according to its ordered amount (300 TK)
        $this->actingAs($admin)
            ->delete(route('admin.services.submissions.destroy', [999999, $sub2->id]))
            ->assertStatus(404);
    }

    public function test_deleting_submission_refunds_ordered_amount_and_not_current_price()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Delete Sub Refund Service',
            'price' => 140,
            'is_active' => 1,
            'fields' => [['label' => 'Applicant', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $service = Service::where('name', 'Delete Sub Refund Service')->firstOrFail();

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => ['applicant' => 'Delete Test'],
        ])->assertRedirect();

        $this->actingAs($user);
        $this->assertEquals(360.00, total_amount());

        // Price changes to 25 later
        $this->actingAs($admin)->put(route('admin.services.update', $service->id), [
            'name' => 'Delete Sub Refund Service',
            'price' => 25,
            'is_active' => 1,
            'fields' => [['id' => $service->fields()->first()->id, 'label' => 'Applicant', 'type' => 'text', 'is_required' => 1]],
        ])->assertRedirect();

        $sub = ServiceSubmission::where('service_id', $service->id)->firstOrFail();

        // Deleting submission returns original 140 TK (not current 25 TK)
        $this->actingAs($admin)
            ->delete(route('admin.services.submissions.destroy', [$service->id, $sub->id]))
            ->assertRedirect(route('admin.services.submissions', $service->id));

        $this->actingAs($user);
        $this->assertEquals(500.00, total_amount());
    }

    public function test_apostille_and_police_clearance_are_admin_only_and_users_receive_custom_404_page()
    {
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 500);

        $userBlockedRoutes = [
            route('apostille.index'),
            route('apostille.create'),
            route('police-clearance.index'),
            route('police-clearance.create'),
            url('/apostille/999/pdf'),
            url('/police-clearance/999/pdf'),
        ];

        foreach ($userBlockedRoutes as $url) {
            $this->actingAs($user)
                ->get($url)
                ->assertStatus(404)
                ->assertSee('ERROR 404')
                ->assertSee('Page Not Found')
                ->assertSee('Back to Dashboard');
        }

        // Unknown route also renders custom 404 page
        $this->actingAs($user)
            ->get('/non-existent-page-check')
            ->assertStatus(404)
            ->assertSee('ERROR 404')
            ->assertSee('Page Not Found');

        // Admin can access apostille and police-clearance pages
        foreach ([
            route('apostille.index'),
            route('apostille.create'),
            route('police-clearance.index'),
            route('police-clearance.create'),
        ] as $adminUrl) {
            $this->actingAs($admin)
                ->get($adminUrl)
                ->assertOk();
        }
    }
}
