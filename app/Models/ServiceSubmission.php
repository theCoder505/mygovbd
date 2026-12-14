<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceSubmission extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::deleting(function (ServiceSubmission $submission) {
            Service::deleteNotificationsFor('submission_id', $submission->id);
        });
    }

    public const STATUSES = [
        'Pending',
        'In Review',
        'Completed',
        'Rejected',
    ];

    protected $fillable = [
        'service_id',
        'user_id',
        'order_id',
        'amount_charged',
        'form_data',
        'status',
        'admin_note',
        'result_file_path',
        'result_file_name',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'amount_charged' => 'decimal:2',
        'form_data' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Completed' => 'badge-success',
            'In Review' => 'badge-info',
            'Rejected' => 'badge-danger',
            default => 'badge-warning',
        };
    }
}
