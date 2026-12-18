<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceSubmission;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mpdf\Mpdf;

class ServiceSubmissionPdfGenerator
{
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    public function download(Service $service, ServiceSubmission $submission): Response
    {
        $pdfBinary = $this->generateBinary($service, $submission);
        $slug = Str::slug($service->name) ?: 'submission';
        $filename = "{$slug}-submission-{$submission->id}.pdf";

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function generateBinary(Service $service, ServiceSubmission $submission): string
    {
        $submission->loadMissing(['user', 'reviewer']);

        $entries = $this->prepareFormEntries($submission->form_data ?? []);
        $resultFile = $this->prepareMediaItem(
            $submission->result_file_path,
            $submission->result_file_name,
            null
        );

        $tempDir = storage_path('app/mpdf');
        if (! File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 12,
            'margin_right' => 12,
            'margin_top' => 14,
            'margin_bottom' => 14,
            'tempDir' => $tempDir,
            'default_font' => 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        $mpdf->SetTitle($service->name . ' - Submission #' . $submission->id);

        $html = view('services.submission-pdf', [
            'service' => $service,
            'submission' => $submission,
            'entries' => $entries,
            'resultFile' => $resultFile,
        ])->render();

        $mpdf->WriteHTML($html);

        return $mpdf->Output('', 'S');
    }

    private function prepareFormEntries(array $formData): array
    {
        $prepared = [];

        foreach ($formData as $entry) {
            $type = (string) ($entry['type'] ?? 'text');
            $label = (string) ($entry['label'] ?? 'Field');
            $val = $entry['value'] ?? null;

            $item = [
                'label' => $label,
                'type' => $type,
                'kind' => 'text',
                'value' => $val,
                'media' => null,
            ];

            if (in_array($type, ['image', 'file'], true)) {
                $ext = $entry['extension'] ?? null;
                $originalName = $entry['original_name'] ?? null;
                $media = $this->prepareMediaItem(is_string($val) ? $val : null, $originalName, $ext, $type === 'image');
                $item['kind'] = $media ? ($media['is_image'] ? 'image' : 'file') : 'empty_file';
                $item['media'] = $media;
            } elseif (is_array($val)) {
                $item['kind'] = 'list';
            }

            $prepared[] = $item;
        }

        return $prepared;
    }

    private function prepareMediaItem(?string $path, ?string $originalName = null, ?string $ext = null, bool $forceImage = false): ?array
    {
        if (! $path) {
            return null;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        $resolvedExt = strtolower((string) ($ext ?: pathinfo($originalName ?: $cleanPath, PATHINFO_EXTENSION)));
        $isImage = $forceImage || in_array($resolvedExt, self::IMAGE_EXTENSIONS, true);
        $liveUrl = service_media_url($cleanPath);
        $displayName = $originalName ?: basename($cleanPath);
        $embedSrc = null;

        if ($isImage) {
            $embedSrc = $this->resolveEmbeddableImageSource($cleanPath, $resolvedExt);
        }

        return [
            'path' => $cleanPath,
            'name' => $displayName,
            'ext' => strtoupper($resolvedExt ?: 'FILE'),
            'is_image' => $isImage,
            'live_url' => $liveUrl,
            'embed_src' => $embedSrc,
        ];
    }

    /**
     * Resolve an mPDF-safe local image path or data URI so PDF rendering never depends on HTTP auth.
     */
    private function resolveEmbeddableImageSource(string $cleanPath, string $ext): ?string
    {
        if (! Storage::disk('public')->exists($cleanPath)) {
            return null;
        }

        $fullPath = Storage::disk('public')->path($cleanPath);
        if (! is_file($fullPath) || ! is_readable($fullPath)) {
            return null;
        }

        if ($ext === 'webp' && function_exists('imagecreatefromwebp') && function_exists('imagepng')) {
            $img = @imagecreatefromwebp($fullPath);
            if ($img !== false) {
                ob_start();
                imagepng($img);
                $pngData = ob_get_clean();
                imagedestroy($img);

                if ($pngData !== false && $pngData !== '') {
                    return 'data:image/png;base64,' . base64_encode($pngData);
                }
            }

            return null;
        }

        return $fullPath;
    }
}
