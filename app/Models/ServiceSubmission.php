<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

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
        'Cancelled',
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
        'refunded_at',
    ];

    protected $casts = [
        'amount_charged' => 'decimal:2',
        'form_data' => 'array',
        'reviewed_at' => 'datetime',
        'refunded_at' => 'datetime',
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
            'Rejected', 'Cancelled' => 'badge-danger',
            default => 'badge-warning',
        };
    }

    /**
     * Format submitted form data into plain-text "Label: Value" lines for clipboard copy.
     */
    public function copyFormDataText(): string
    {
        $lines = [];

        foreach ($this->form_data ?? [] as $entry) {
            $label = $entry['label'] ?? 'Field';
            $type = $entry['type'] ?? 'text';
            $val = $entry['value'] ?? null;

            if (in_array($type, ['image', 'file'], true)) {
                $formattedVal = $val ? service_media_url($val) : '-';
            } elseif (is_array($val)) {
                $formattedVal = count($val) ? implode(', ', $val) : '-';
            } else {
                $formattedVal = ($val !== null && $val !== '') ? (string) $val : '-';
            }

            $lines[] = "{$label}: {$formattedVal}";
        }

        return implode("\n", $lines);
    }

    /**
     * Refund the original ordered amount (amount_charged) once to the user's wallet.
     */
    public function refundToUser(): bool
    {
        return DB::transaction(function () {
            $locked = static::where('id', $this->id)->lockForUpdate()->first();
            if (! $locked || $locked->refunded_at !== null) {
                return false;
            }

            $refundAmount = (float) $locked->amount_charged;
            if ($refundAmount <= 0 || ! User::where('id', $locked->user_id)->exists()) {
                $locked->update(['refunded_at' => now()]);
                $this->refunded_at = $locked->refunded_at;

                return false;
            }

            PaymentTransaction::create([
                'user_id' => $locked->user_id,
                'paymentID' => 'SERVICE-REFUND',
                'trxID' => 'REFUND-SUB-' . $locked->id,
                'paymentExecuteTime' => now()->format('Y-m-d H:i:s'),
                'amount' => $refundAmount,
                'currency' => 'BDT',
                'merchantInvoice' => 'REFUND-SUB-' . $locked->id,
                'transactionStatus' => 'Refunded',
            ]);

            $locked->update(['refunded_at' => now()]);
            $this->refunded_at = $locked->refunded_at;

            return true;
        });
    }
}
