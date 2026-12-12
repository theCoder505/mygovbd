<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apostille extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_no',
        'certificate_no',
        'certificate_date',
        'dsb_signature_name',
        'seal_or_stamp_location',
        'acting_in_capacity_of',
        'certified_location',
        'ministry_signature_name',
        'digitally_signed_by',
        'ministry_signature_image',
        'status',
        'is_generate_qr',
        'created_by',
    ];

    protected $casts = [
        'certificate_date' => 'datetime',
        'is_generate_qr' => 'boolean',
    ];

    public function documents()
    {
        return $this->hasMany(ApostileDocument::class, 'apostile_id');
    }
}
