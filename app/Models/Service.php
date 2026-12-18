<?php

namespace App\Models;

use App\Notifications\ServiceSubmissionAcceptedNotification;
use App\Notifications\ServiceSubmittedNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    public const DEFAULT_ICON_CLASS = 'fa fa-layer-group';

    public static function deleteNotificationsFor(string $dataKey, int $targetId): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $ids = DatabaseNotification::whereIn('type', [
            ServiceSubmittedNotification::class,
            ServiceSubmissionAcceptedNotification::class,
        ])
            ->get(['id', 'data'])
            ->filter(fn (DatabaseNotification $n) => (int) ($n->data[$dataKey] ?? 0) === $targetId)
            ->pluck('id')
            ->all();

        if ($ids !== []) {
            DatabaseNotification::whereIn('id', $ids)->delete();
        }
    }

    protected $fillable = [
        'service_group_id',
        'name',
        'slug',
        'tagline',
        'description',
        'information',
        'notification',
        'icon_path',
        'icon_class',
        'price',
        'is_active',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'service_group_id' => 'integer',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function resolvedIconClass(): string
    {
        return normalize_fa_icon_class($this->icon_class, self::DEFAULT_ICON_CLASS);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ServiceGroup::class, 'service_group_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(ServiceField::class)->orderBy('sort_order')->orderBy('id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ServiceSubmission::class)->latest();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'service';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
