<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceField extends Model
{
    use HasFactory;

    public const TYPES = [
        'text' => 'Short Text Input',
        'number' => 'Number Input',
        'date' => 'Date Input',
        'textarea' => 'Paragraph / Textarea',
        'select' => 'Dropdown (Select Options)',
        'radio' => 'Multiple Choice (Radio)',
        'checkbox' => 'Checkboxes (Multi-Select)',
        'image' => 'Image Upload (Preview, Max 5MB)',
        'file' => 'Document / File Upload (Max 5MB)',
    ];

    public const OPTION_TYPES = ['select', 'radio', 'checkbox'];

    public const FILE_TYPE_SPECS = [
        'image' => [
            'label' => 'Image (JPG, PNG, GIF, WEBP)',
            'extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'accept' => '.jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp',
        ],
        'pdf' => [
            'label' => 'PDF (.pdf)',
            'extensions' => ['pdf'],
            'accept' => '.pdf,application/pdf',
        ],
        'word' => [
            'label' => 'Word (.doc, .docx)',
            'extensions' => ['doc', 'docx'],
            'accept' => '.doc,.docx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ],
        'xlsx' => [
            'label' => 'Excel (.xls, .xlsx)',
            'extensions' => ['xls', 'xlsx'],
            'accept' => '.xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ],
    ];

    protected $fillable = [
        'service_id',
        'label',
        'field_key',
        'type',
        'options',
        'allowed_file_types',
        'placeholder',
        'reference_image_path',
        'is_required',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'allowed_file_types' => 'array',
        'is_required' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function allowedExtensions(): array
    {
        if ($this->type === 'image') {
            return self::FILE_TYPE_SPECS['image']['extensions'];
        }

        if ($this->type !== 'file') {
            return [];
        }

        $types = $this->allowed_file_types ?? [];
        $extensions = [];
        foreach ($types as $type) {
            if (isset(self::FILE_TYPE_SPECS[$type])) {
                $extensions = array_merge($extensions, self::FILE_TYPE_SPECS[$type]['extensions']);
            }
        }

        return array_values(array_unique($extensions));
    }

    public function acceptAttribute(): string
    {
        if ($this->type === 'image') {
            return self::FILE_TYPE_SPECS['image']['accept'];
        }

        if ($this->type !== 'file') {
            return '';
        }

        $accepts = [];
        foreach (($this->allowed_file_types ?? []) as $type) {
            if (isset(self::FILE_TYPE_SPECS[$type])) {
                $accepts[] = self::FILE_TYPE_SPECS[$type]['accept'];
            }
        }

        return implode(',', $accepts);
    }

    public function allowedFileLabels(): string
    {
        if ($this->type === 'image') {
            return self::FILE_TYPE_SPECS['image']['label'];
        }

        $labels = [];
        foreach (($this->allowed_file_types ?? []) as $type) {
            if (isset(self::FILE_TYPE_SPECS[$type])) {
                $labels[] = self::FILE_TYPE_SPECS[$type]['label'];
            }
        }

        return implode(', ', $labels);
    }
}
