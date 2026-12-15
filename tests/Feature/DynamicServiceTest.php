<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Service;
use App\Models\ServiceSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DynamicServiceTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(int $role = 2, float $balance = 0): User
    {
        $user = User::factory()->create([
            'role' => $role,
            'mobile' => '01700000000',
        ]);

        if ($balance > 0) {
            PaymentTransaction::create([
                'user_id' => $user->id,
                'paymentID' => 'TESTPAY',
                'trxID' => 'TESTTRX',
                'paymentExecuteTime' => now()->format('Y-m-d'),
                'amount' => $balance,
                'currency' => 'BDT',
                'merchantInvoice' => 'INV-TEST',
                'transactionStatus' => 'Completed',
            ]);
        }

        return $user;
    }

    public function test_non_admin_cannot_access_admin_service_routes()
    {
        $user = $this->createUser(2);

        $this->actingAs($user)
            ->get(route('admin.service-groups.index'))
            ->assertStatus(403);

        $this->actingAs($user)
            ->get(route('admin.services.create'))
            ->assertStatus(403);
    }

    public function test_admin_can_create_dynamic_service_and_validates_icon_size()
    {
        Storage::fake('public');
        $admin = $this->createUser(1);

        // Oversized icon (> 5MB = 5120 KB) fails validation
        $tooBigIcon = UploadedFile::fake()->image('big.png')->size(6000);
        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'name' => 'Passport Verification',
                'tagline' => 'Fast verification',
                'price' => 150,
                'is_active' => 1,
                'icon' => $tooBigIcon,
                'fields' => [
                    ['label' => 'Full Name', 'type' => 'text', 'is_required' => 1],
                ],
            ])
            ->assertSessionHasErrors('icon');

        // Valid service creation
        $icon = UploadedFile::fake()->image('icon.png', 100, 100)->size(200);
        $response = $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'NID Correction',
            'tagline' => 'Instant NID correction',
            'description' => 'Please upload clear documents.',
            'price' => 120,
            'is_active' => 1,
            'icon' => $icon,
            'fields' => [
                ['label' => 'Applicant Name', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Address', 'type' => 'textarea', 'is_required' => 1],
                ['label' => 'Gender', 'type' => 'radio', 'is_required' => 1, 'options' => ['Male', 'Female']],
                ['label' => 'Division', 'type' => 'select', 'is_required' => 1, 'options' => ['Dhaka', 'Chattogram']],
                ['label' => 'Services Needed', 'type' => 'checkbox', 'is_required' => 1, 'options' => ['Name Fix', 'DOB Fix']],
                ['label' => 'Photo', 'type' => 'image', 'is_required' => 1],
                ['label' => 'Supporting PDF', 'type' => 'file', 'is_required' => 1, 'allowed_file_types' => ['pdf']],
            ],
        ]);

        $response->assertRedirect(route('admin.service-groups.ungrouped'));

        $service = Service::where('name', 'NID Correction')->first();
        $this->assertNotNull($service);
        $this->assertEquals('Instant NID correction', $service->tagline);
        $this->assertEquals(120.00, (float) $service->price);
        $this->assertTrue($service->is_active);
        Storage::disk('public')->assertExists($service->icon_path);
        $this->assertCount(7, $service->fields);
    }

    public function test_user_sees_wallet_and_service_in_dashboard_and_sidebar_and_submits_with_deduction()
    {
        Storage::fake('public');
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 200);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Birth Info Update',
            'tagline' => 'Quick online service',
            'price' => 75,
            'is_active' => 1,
            'fields' => [
                ['label' => 'Full Name', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Gender', 'type' => 'radio', 'is_required' => 1, 'options' => ['Male', 'Female']],
                ['label' => 'Photo', 'type' => 'image', 'is_required' => 1],
                ['label' => 'PDF Doc', 'type' => 'file', 'is_required' => 1, 'allowed_file_types' => ['pdf']],
            ],
        ])->assertRedirect();

        $service = Service::where('name', 'Birth Info Update')->firstOrFail();

        // User sees wallet balance on dashboard and service in sidebar (without dashboard service cards)
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('200.00 TK')
            ->assertSee('Quick online service')
            ->assertDontSee('Available Services');

        // Reject wrong file type (.xlsx when only pdf is allowed)
        $wrongFile = UploadedFile::fake()->create('sheet.xlsx', 50, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $photo = UploadedFile::fake()->image('photo.jpg', 120, 120)->size(100);

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => [
                'full_name' => 'Rahim Uddin',
                'gender' => 'Male',
                'photo' => $photo,
                'pdf_doc' => $wrongFile,
            ],
        ])->assertSessionHasErrors('fields.pdf_doc');

        $this->assertDatabaseCount('service_submissions', 0);

        // Valid submission deducts 75 TK from wallet
        $pdfFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $photo2 = UploadedFile::fake()->image('photo2.jpg', 120, 120)->size(100);

        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => [
                'full_name' => 'Rahim Uddin',
                'gender' => 'Male',
                'photo' => $photo2,
                'pdf_doc' => $pdfFile,
            ],
        ])->assertRedirect(route('services.show', $service->slug));

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();
        $this->assertEquals(75.00, (float) $submission->amount_charged);
        $this->assertEquals('Pending', $submission->status);

        // Wallet balance should now be 200 - 75 = 125
        $this->actingAs($user);
        $this->assertEquals(125.00, total_amount());

        // User sees submission on service page
        $this->actingAs($user)
            ->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee('Rahim Uddin')
            ->assertSee('Pending');

        // Admin reviews submission and posts result
        $resultPdf = UploadedFile::fake()->create('result.pdf', 50, 'application/pdf');
        $this->actingAs($admin)->put(route('admin.services.submissions.update', [$service->id, $submission->id]), [
            'status' => 'Completed',
            'admin_note' => 'Verified and approved.',
            'result_file' => $resultPdf,
        ])->assertRedirect(route('admin.services.submissions.show', [$service->id, $submission->id]));

        $submission->refresh();
        $this->assertEquals('Completed', $submission->status);
        $this->assertEquals('Verified and approved.', $submission->admin_note);
        Storage::disk('public')->assertExists($submission->result_file_path);

        // User sees result on service page (icon shown, no filename)
        $this->actingAs($user)
            ->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee('Completed')
            ->assertSee('Verified and approved.')
            ->assertDontSee('result.pdf')
            ->assertSee('fa-file-pdf');
    }

    public function test_insufficient_wallet_blocks_submission_and_disabled_service_blocks_submission()
    {
        $admin = $this->createUser(1);
        $poorUser = $this->createUser(2, 20);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Expensive Service',
            'price' => 100,
            'is_active' => 1,
            'fields' => [
                ['label' => 'Note', 'type' => 'text', 'is_required' => 1],
            ],
        ])->assertRedirect();

        $service = Service::where('name', 'Expensive Service')->firstOrFail();

        $this->actingAs($poorUser)->post(route('services.submit', $service->slug), [
            'fields' => ['note' => 'Hello'],
        ])->assertSessionHas('error');

        $this->assertEquals(0, ServiceSubmission::where('service_id', $service->id)->count());
        $this->assertEquals(0, Order::where('user_id', $poorUser->id)->count());

        // Disable all services
        $this->actingAs($admin)
            ->post(route('admin.services.toggle-all'), ['action' => 'disable'])
            ->assertRedirect();

        $service->refresh();
        $this->assertFalse($service->is_active);

        $richUser = $this->createUser(2, 500);
        $this->actingAs($richUser)->post(route('services.submit', $service->slug), [
            'fields' => ['note' => 'Try disabled'],
        ])->assertSessionHas('error');

        $this->assertEquals(0, ServiceSubmission::where('service_id', $service->id)->count());

        // Admin deletes service -> redirects to ungrouped services page
        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service->id))
            ->assertRedirect(route('admin.service-groups.ungrouped'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_pages_render_and_service_edit_and_submission_delete_work()
    {
        Storage::fake('public');
        $admin = $this->createUser(1);
        $user = $this->createUser(2, 300);

        $this->actingAs($admin)->get('/')->assertOk()->assertSee('Dynamic Services System');
        $this->actingAs($admin)->get(route('admin.services.create'))->assertOk()->assertSee('Form Fields Builder');

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Trade License',
            'tagline' => 'Business license',
            'price' => 50,
            'is_active' => 1,
            'fields' => [
                ['label' => 'Business Name', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Owner Photo', 'type' => 'image', 'is_required' => 0],
            ],
        ])->assertRedirect();

        $service = Service::where('name', 'Trade License')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.service-groups.ungrouped'))->assertOk()->assertSee('Trade License');
        $this->actingAs($admin)->get(route('admin.services.edit', $service->id))->assertOk()->assertSee('Business Name');

        // Edit service: rename, update existing field, add Word/Excel file field (stays on edit page)
        $firstField = $service->fields()->first();
        $this->actingAs($admin)->put(route('admin.services.update', $service->id), [
            'name' => 'Trade License Pro',
            'tagline' => 'Updated tagline',
            'price' => 80,
            'is_active' => 1,
            'fields' => [
                ['id' => $firstField->id, 'label' => 'Company Name', 'type' => 'text', 'is_required' => 1],
                ['label' => 'Document', 'type' => 'file', 'is_required' => 1, 'allowed_file_types' => ['word', 'xlsx']],
            ],
        ])->assertRedirect(route('admin.services.edit', $service->id));

        $service->refresh();
        $this->assertEquals('Trade License Pro', $service->name);
        $this->assertEquals(80.00, (float) $service->price);
        $this->assertCount(2, $service->fields);

        // User submits Word document
        $docx = UploadedFile::fake()->create('application.docx', 50, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->actingAs($user)->post(route('services.submit', $service->slug), [
            'fields' => [
                'company_name' => 'Acme Ltd',
                'document' => $docx,
            ],
        ])->assertRedirect();

        $submission = ServiceSubmission::where('service_id', $service->id)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.services.submissions', $service->id))->assertOk()->assertSee('Acme Ltd');
        $this->actingAs($admin)->get(route('admin.services.submissions.show', [$service->id, $submission->id]))->assertOk()->assertSee('Acme Ltd');

        // Delete submission
        $this->actingAs($admin)
            ->delete(route('admin.services.submissions.destroy', [$service->id, $submission->id]))
            ->assertRedirect(route('admin.services.submissions', $service->id));

        $this->assertDatabaseMissing('service_submissions', ['id' => $submission->id]);
    }
}
