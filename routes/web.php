<?php

use App\Http\Controllers\ConversationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::domain('apostille.mygovbd.ink')
    ->get('application-details/{certificate_no}', [\App\Http\Controllers\ApostilleController::class, 'publicShow'])
    ->name('apostille.public');

Route::get('/storage-link', function () {
    Artisan::call('storage:link');

    return response()->json([
        'success' => true,
        'message' => Artisan::output(),
    ]);
});

Route::get('/clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('storage:link');

    return 'Cleared!';
});

Route::group(['middleware' => 'auth'], function () {
    Route::get('/', function () {
        return view('dashboard');
    });
    Route::get('check', function () {
        $pdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'default_font' => 'solaimanlipi', 'format' => [210, 300]]);
        $html = '<p>Hello World,আমার সোনার ম্যাট্রিক্স আব্দুস সাত্তার</p>';
        // \View::make('surokkha.pdf-generated')->with(['data'=>$data]);
        // $html->render();

        $pdf->WriteHTML($html);

        $pdf->Output('test.pdf', 'D');
    });
    Route::resource('user', UserController::class)->only(['index', 'store']);
    Route::post('hospital', [UserController::class, 'store_hospital'])->name('hospital.store');

    Route::post('vaccine', [UserController::class, 'store_vaccine'])->name('vaccine.store');
    Route::resource('information', InformationController::class)->except(['index', 'show', 'destroy']);
    Route::get('information/{uid?}', [InformationController::class, 'index'])->name('information.index');
    Route::get('informations', [InformationController::class, 'all_information'])->name('all_information');
    Route::get('users', [UserController::class, 'all_users'])->name('all-users');
    Route::get('user-delete/{id}', [UserController::class, 'user_delete'])->name('user-delete');
    Route::get('info-delete/{id}', [InformationController::class, 'delete'])->name('info-delete');

    Route::middleware('admin.404')->group(function () {
        Route::get('apostille/{apostille}/pdf', [\App\Http\Controllers\ApostilleController::class, 'pdf'])->name('apostille.pdf');
        Route::resource('apostille', \App\Http\Controllers\ApostilleController::class);

        Route::get('police-clearance/{id}/pdf', [\App\Http\Controllers\PoliceClearanceController::class, 'pdf'])->name('police-clearance.pdf');
        Route::patch('police-clearance/{id}/toggle-status', [\App\Http\Controllers\PoliceClearanceController::class, 'toggleStatus'])->name('police-clearance.toggle-status');
        Route::resource('police-clearance', \App\Http\Controllers\PoliceClearanceController::class);
    });

    // Run pending Laravel migrations from the authenticated admin account only.
    Route::get('/run-migration', function () {
        abort_unless(auth()->check() && (int) auth()->user()->role === 1, 403);

        Artisan::call('migrate', ['--force' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Migration command completed.',
            'output' => Artisan::output(),
        ]);
    })->name('run-migration');

    Route::get('change-password', [UserController::class, 'change_password'])->name('change-password.index');
    Route::post('change-password', [UserController::class, 'store_password'])->name('change-password.store');

    Route::get('user-change-password/{id}', [UserController::class, 'user_change_password'])->name('change-password.user');
    Route::post('user-change-password/{id}', [UserController::class, 'store_user_password'])->name('change-user-password.store');

    Route::get('conversation', [ConversationController::class, 'conversation'])->name('conversation.admin.index');
    Route::get('conversation/user/{id}', [ConversationController::class, 'conversation_for_user'])->name('conversation.user');
    Route::post('conversation', [ConversationController::class, 'conversation_store'])->name('conversation.admin.store');

    // provide credit
    Route::post('add-amount', [HomeController::class, 'add_amount'])->name('add-amount');
    Route::post('set-dose-date1', [HomeController::class, 'set_dose_date_1'])->name('set_dose_date_1');
    Route::post('set-dose-date2', [HomeController::class, 'set_dose_date_2'])->name('set_dose_date_2');
    Route::post('set-dose-date3', [HomeController::class, 'set_dose_date_3'])->name('set_dose_date_3');

    Route::get('/recharge-acount', [\App\Http\Controllers\HomeController::class, 'recharge'])->name('recharge');

    Route::get('/bkash/payment', [App\Http\Controllers\BkashTokenizePaymentController::class, 'index']);
    Route::post('/bkash/create-payment', [App\Http\Controllers\BkashTokenizePaymentController::class, 'createPayment'])->name('bkash-create-payment');
    Route::get('/bkash/callback', [App\Http\Controllers\BkashTokenizePaymentController::class, 'callBack'])->name('bkash-callBack');

    // //search payment
    // Route::get('/bkash/search/{trxID}', [App\Http\Controllers\BkashTokenizePaymentController::class,'searchTnx'])->name('bkash-serach');

    // //refund payment routes
    // Route::get('/bkash/refund', [App\Http\Controllers\BkashTokenizePaymentController::class,'refund'])->name('bkash-refund');
    // Route::get('/bkash/refund/status', [App\Http\Controllers\BkashTokenizePaymentController::class,'refundStatus'])->name('bkash-refund-status');

    Route::get('/setting', [\App\Http\Controllers\HomeController::class, 'setting'])->name('setting');
    Route::post('/setting-troe', [\App\Http\Controllers\HomeController::class, 'setting_store'])->name('setting.store');

    // Dynamic Services (Admin)
    Route::prefix('admin/service-groups')->name('admin.service-groups.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'store'])->name('store');
        Route::patch('/order', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'saveOrder'])->name('save-order');
        Route::get('/ungrouped', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'ungrouped'])->name('ungrouped');
        Route::get('/{serviceGroup}', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'show'])->name('show');
        Route::patch('/{serviceGroup}', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'update'])->name('update');
        Route::patch('/{serviceGroup}/toggle-status', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{serviceGroup}', [\App\Http\Controllers\Admin\ServiceGroupController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/services')->name('admin.services.')->group(function () {
        Route::get('/results', [\App\Http\Controllers\Admin\ServiceController::class, 'allSubmissions'])->name('results.index');
        Route::patch('/results/bulk-complete', [\App\Http\Controllers\Admin\ServiceController::class, 'bulkCompleteAllSubmissions'])->name('results.bulk-complete');
        Route::get('/create', [\App\Http\Controllers\Admin\ServiceController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\ServiceController::class, 'store'])->name('store');
        Route::post('/toggle-all', [\App\Http\Controllers\Admin\ServiceController::class, 'toggleAll'])->name('toggle-all');
        Route::patch('/order', [\App\Http\Controllers\Admin\ServiceController::class, 'saveOrder'])->name('save-order');
        Route::get('/{service}/edit', [\App\Http\Controllers\Admin\ServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'update'])->name('update');
        Route::patch('/{service}/name', [\App\Http\Controllers\Admin\ServiceController::class, 'updateName'])->name('update-name');
        Route::patch('/{service}/tagline', [\App\Http\Controllers\Admin\ServiceController::class, 'updateTagline'])->name('update-tagline');
        Route::patch('/{service}/group', [\App\Http\Controllers\Admin\ServiceController::class, 'updateGroup'])->name('update-group');
        Route::patch('/{service}/order', [\App\Http\Controllers\Admin\ServiceController::class, 'updateOrder'])->name('update-order');
        Route::patch('/{service}/toggle-status', [\App\Http\Controllers\Admin\ServiceController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'destroy'])->name('destroy');

        Route::get('/{service}/submissions', [\App\Http\Controllers\Admin\ServiceController::class, 'submissions'])->name('submissions');
        Route::patch('/{service}/submissions/bulk-complete', [\App\Http\Controllers\Admin\ServiceController::class, 'bulkCompleteSubmissions'])->name('submissions.bulk-complete');
        Route::get('/{service}/submissions/{submission}/pdf', [\App\Http\Controllers\Admin\ServiceController::class, 'downloadSubmissionPdf'])->name('submissions.pdf');
        Route::get('/{service}/submissions/{submission}', [\App\Http\Controllers\Admin\ServiceController::class, 'showSubmission'])->name('submissions.show');
        Route::put('/{service}/submissions/{submission}', [\App\Http\Controllers\Admin\ServiceController::class, 'updateSubmission'])->name('submissions.update');
        Route::patch('/{service}/submissions/{submission}/status', [\App\Http\Controllers\Admin\ServiceController::class, 'updateSubmissionStatus'])->name('submissions.update-status');
        Route::patch('/{service}/submissions/{submission}/cancel', [\App\Http\Controllers\Admin\ServiceController::class, 'cancelSubmission'])->name('submissions.cancel');
        Route::delete('/{service}/submissions/{submission}', [\App\Http\Controllers\Admin\ServiceController::class, 'destroySubmission'])->name('submissions.destroy');
    });

    // Admin Notifications
    Route::prefix('admin/notifications')->name('admin.notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
        Route::get('/{id}/visit', [\App\Http\Controllers\Admin\NotificationController::class, 'visit'])->name('visit');
        Route::post('/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/bulk-destroy', [\App\Http\Controllers\Admin\NotificationController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::post('/{id}/mark-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('destroy');
    });

    // User Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::get('/{id}/visit', [\App\Http\Controllers\NotificationController::class, 'visit'])->name('visit');
        Route::post('/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/bulk-destroy', [\App\Http\Controllers\NotificationController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::post('/{id}/mark-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::delete('/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('destroy');
    });

    // Dynamic Services (User)
    Route::get('/service-media/{path}', [\App\Http\Controllers\UserServiceController::class, 'media'])
        ->where('path', '.*')
        ->name('service.media');
    Route::get('/services/{service:slug}/submissions/{submission}/pdf', [\App\Http\Controllers\UserServiceController::class, 'downloadSubmissionPdf'])->name('services.submissions.pdf');
    Route::get('/services/{service:slug}/submissions/{submission}', [\App\Http\Controllers\UserServiceController::class, 'showSubmission'])->name('services.submissions.show');
    Route::get('/services/{service:slug}', [\App\Http\Controllers\UserServiceController::class, 'show'])->name('services.show');
    Route::post('/services/{service:slug}', [\App\Http\Controllers\UserServiceController::class, 'submit'])->name('services.submit');
});

Route::get('help', [ConversationController::class, 'index'])->name('conversation.index');
Route::post('help', [ConversationController::class, 'store'])->name('conversation.store');

Route::get('download/{id}', [PdfController::class, 'download'])->name('download_pdf');
Route::get('certificate-download/{id}', [PdfController::class, 'download'])->name('certificate.download');
Route::get('pdf/{id}', [PdfController::class, 'print'])->name('print');
Route::get('verify/online/{id}', [InformationController::class, 'verify_online'])->name('verify_online');
Auth::routes(['password.confirm' => false, 'password.email' => false, 'password.request' => false, 'password.reset' => false, 'password.update' => false, 'register' => true]);

Route::domain('pcc-police.govbd.live')->get('police-clearance/verify/{certificateId}', [\App\Http\Controllers\PoliceClearanceController::class, 'verify'])->name('police-clearance.verify');
