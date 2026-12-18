<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\ServiceField;
use App\Models\ServiceSubmission;
use App\Models\User;
use App\Notifications\ServiceSubmissionAcceptedNotification;
use App\Notifications\ServiceSubmittedNotification;
use App\Services\ServiceSubmissionPdfGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserServiceController extends Controller
{
    public function show(Service $service)
    {
        $service->load(['fields', 'group']);

        $submissions = ServiceSubmission::where('service_id', $service->id)
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        $walletBalance = total_amount();

        return view('services.show', compact('service', 'submissions', 'walletBalance'));
    }

    public function showSubmission(Service $service, ServiceSubmission $submission)
    {
        abort_unless($submission->service_id === $service->id, 404);
        abort_unless((int) $submission->user_id === (int) auth()->id() || (int) auth()->user()->role === 1, 403);

        if (Schema::hasTable('notifications')) {
            auth()->user()
                ->unreadNotifications()
                ->where('type', ServiceSubmissionAcceptedNotification::class)
                ->get()
                ->filter(fn ($notification) => (int) ($notification->data['submission_id'] ?? 0) === (int) $submission->id)
                ->each->markAsRead();
        }

        $submission->load(['service', 'reviewer']);

        return view('services.submission-show', compact('service', 'submission'));
    }

    public function downloadSubmissionPdf(Service $service, ServiceSubmission $submission, ServiceSubmissionPdfGenerator $pdfGenerator)
    {
        abort_unless($submission->service_id === $service->id, 404);
        abort_unless((int) $submission->user_id === (int) auth()->id() || (int) auth()->user()->role === 1, 403);

        return $pdfGenerator->download($service, $submission);
    }

    public function submit(Request $request, Service $service)
    {
        if ((int) auth()->user()->role === 1) {
            return redirect()
                ->route('services.show', $service->slug)
                ->with('error', 'Administrators cannot submit service forms. Only regular users can apply.');
        }

        if (! $service->is_active) {
            return redirect()
                ->route('services.show', $service->slug)
                ->with('error', 'This service is currently disabled by the administrator.');
        }

        $service->load('fields');

        $this->validateDynamicSubmission($request, $service);

        $chargeAmount = (float) $service->price;

        if ($chargeAmount > 0 && total_amount() < $chargeAmount) {
            return back()
                ->withInput()
                ->with('error', 'Your wallet balance is insufficient (' . number_format(total_amount(), 2) . ' TK). Required: ' . number_format($chargeAmount, 2) . ' TK. Please recharge your account.');
        }

        $storedFiles = [];

        try {
            $submission = DB::transaction(function () use ($request, $service, $chargeAmount, &$storedFiles) {
                // Lock user row to prevent concurrent submissions overdrafting the wallet
                User::where('id', auth()->id())->lockForUpdate()->first();

                $currentBalance = total_amount();
                if ($chargeAmount > 0 && $currentBalance < $chargeAmount) {
                    throw new \RuntimeException('INSUFFICIENT_BALANCE');
                }

                $order = null;
                if ($chargeAmount > 0) {
                    $order = Order::create([
                        'user_id' => auth()->id(),
                        'amount' => $chargeAmount,
                    ]);
                }

                $formData = [];
                $submittedValues = $request->input('fields', []);

                foreach ($service->fields as $field) {
                    $key = $field->field_key;
                    $entry = [
                        'field_id' => $field->id,
                        'field_key' => $key,
                        'label' => $field->label,
                        'type' => $field->type,
                        'value' => null,
                    ];

                    if (in_array($field->type, ['image', 'file'], true)) {
                        if ($request->hasFile("fields.{$key}")) {
                            $file = $request->file("fields.{$key}");
                            $targetDir = "service-submissions/{$service->id}";
                            Storage::disk('public')->makeDirectory($targetDir);
                            $path = $file->store($targetDir, 'public');

                            if (! is_string($path) || $path === '') {
                                throw new \RuntimeException('Failed to store uploaded file for ' . $field->label . '.');
                            }

                            $path = ltrim(str_replace('\\', '/', $path), '/');
                            $storedFiles[] = $path;

                            $entry['value'] = $path;
                            $entry['original_name'] = $file->getClientOriginalName();
                            $entry['extension'] = strtolower($file->getClientOriginalExtension());
                            $entry['mime_type'] = $file->getClientMimeType();
                        }
                    } elseif ($field->type === 'checkbox') {
                        $entry['value'] = array_values((array) ($submittedValues[$key] ?? []));
                    } else {
                        $entry['value'] = $submittedValues[$key] ?? null;
                    }

                    $formData[] = $entry;
                }

                return ServiceSubmission::create([
                    'service_id' => $service->id,
                    'user_id' => auth()->id(),
                    'order_id' => $order?->id,
                    'amount_charged' => $chargeAmount,
                    'form_data' => $formData,
                    'status' => 'Pending',
                ]);
            });

            if (Schema::hasTable('notifications')) {
                $admins = User::where('role', 1)->get();
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new ServiceSubmittedNotification($submission));
                }
            }

            return redirect()
                ->route('services.show', $service->slug)
                ->with('success', "Application submitted successfully!");
        } catch (\RuntimeException $e) {
            foreach ($storedFiles as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            if ($e->getMessage() === 'INSUFFICIENT_BALANCE') {
                return back()
                    ->withInput()
                    ->with('error', 'Your wallet balance is low. Please recharge your account.');
            }

            throw $e;
        } catch (\Throwable $e) {
            foreach ($storedFiles as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            throw $e;
        }
    }

    private function validateDynamicSubmission(Request $request, Service $service): void
    {
        $rules = [];
        $attributes = [];
        $messages = [];

        foreach ($service->fields as $field) {
            $inputPath = "fields.{$field->field_key}";
            $attributes[$inputPath] = $field->label;
            $reqRule = $field->is_required ? 'required' : 'nullable';

            switch ($field->type) {
                case 'number':
                    $rules[$inputPath] = [$reqRule, 'numeric'];
                    break;

                case 'date':
                    $rules[$inputPath] = [$reqRule, 'date'];
                    break;

                case 'textarea':
                    $rules[$inputPath] = [$reqRule, 'string', 'max:5000'];
                    break;

                case 'select':
                case 'radio':
                    $options = $field->options ?? [];
                    $rules[$inputPath] = [$reqRule, Rule::in($options)];
                    break;

                case 'checkbox':
                    $options = $field->options ?? [];
                    $rules[$inputPath] = $field->is_required ? ['required', 'array', 'min:1'] : ['nullable', 'array'];
                    $rules["{$inputPath}.*"] = [Rule::in($options)];
                    $attributes["{$inputPath}.*"] = $field->label;
                    break;

                case 'image':
                    $rules[$inputPath] = [$reqRule, 'file', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'];
                    $messages["{$inputPath}.max"] = "{$field->label} must not exceed 5MB.";
                    break;

                case 'file':
                    $allowedExtensions = $field->allowedExtensions();
                    $allowedLabels = $field->allowedFileLabels();
                    $rules[$inputPath] = [
                        $reqRule,
                        'file',
                        'max:5120',
                        function ($attribute, $value, $fail) use ($field, $allowedExtensions, $allowedLabels) {
                            if (! $value) {
                                return;
                            }
                            $ext = strtolower($value->getClientOriginalExtension());
                            if (! in_array($ext, $allowedExtensions, true)) {
                                $fail("{$field->label} must be one of the allowed file types: {$allowedLabels}.");
                                return;
                            }

                            $allowedTypes = $field->allowed_file_types ?? [];
                            $isImageExt = in_array($ext, ServiceField::FILE_TYPE_SPECS['image']['extensions'], true);
                            if ($isImageExt && in_array('image', $allowedTypes, true)) {
                                if (@getimagesize($value->getRealPath()) === false) {
                                    $fail("{$field->label} must be a valid image file.");
                                }
                            }
                        },
                    ];
                    $messages["{$inputPath}.max"] = "{$field->label} must not exceed 5MB.";
                    break;

                case 'text':
                default:
                    $rules[$inputPath] = [$reqRule, 'string', 'max:1000'];
                    break;
            }
        }

        Validator::make($request->all(), $rules, $messages, $attributes)->validate();
    }

    public function media(string $path)
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        } elseif (str_starts_with($cleanPath, 'public/')) {
            $cleanPath = substr($cleanPath, strlen('public/'));
        }

        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            abort(404);
        }

        $isServiceAsset = str_starts_with($cleanPath, 'services/') || str_starts_with($cleanPath, 'service-groups/');
        $isSubmissionAsset = str_starts_with($cleanPath, 'service-submissions/') || str_starts_with($cleanPath, 'service-results/');

        if (! $isServiceAsset && ! $isSubmissionAsset) {
            abort(404);
        }

        if ($isSubmissionAsset && (int) auth()->user()->role !== 1) {
            $ownsFile = ServiceSubmission::where('user_id', auth()->id())
                ->where('result_file_path', $cleanPath)
                ->exists();

            if (! $ownsFile) {
                $userSubmissions = ServiceSubmission::where('user_id', auth()->id())
                    ->whereNotNull('form_data')
                    ->get(['id', 'form_data']);

                foreach ($userSubmissions as $sub) {
                    foreach (($sub->form_data ?? []) as $entry) {
                        $val = $entry['value'] ?? null;
                        if (! is_string($val) || $val === '') {
                            continue;
                        }
                        $normalizedVal = ltrim(str_replace('\\', '/', $val), '/');
                        if (str_starts_with($normalizedVal, 'storage/')) {
                            $normalizedVal = substr($normalizedVal, strlen('storage/'));
                        } elseif (str_starts_with($normalizedVal, 'public/')) {
                            $normalizedVal = substr($normalizedVal, strlen('public/'));
                        }
                        if ($normalizedVal === $cleanPath) {
                            $ownsFile = true;
                            break 2;
                        }
                    }
                }
            }

            abort_unless($ownsFile, 403);
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            return Storage::disk('public')->response($cleanPath);
        }

        $publicFallback = public_path('storage/' . $cleanPath);
        if (is_file($publicFallback) && is_readable($publicFallback)) {
            return response()->file($publicFallback);
        }

        abort(404);
    }
}
