<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ServiceGroup extends Model
{
    use HasFactory;

    public const DEFAULT_ICON_CLASS = 'fas fa-folder';

    protected $fillable = [
        'name',
        'slug',
        'icon_class',
        'icon_path',
        'sort_order',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function resolvedIconClass(): string
    {
        return normalize_fa_icon_class($this->icon_class, self::DEFAULT_ICON_CLASS);
    }

    public function sidebarIconClass(): string
    {
        return fa_sidebar_icon_class($this->resolvedIconClass());
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'service_group_id')->ordered();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'group';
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
