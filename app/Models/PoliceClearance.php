<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoliceClearance extends Model
{
    use HasFactory;

    protected $fillable = [
        'ref_no',
        'certificate_id',
        'certificate_type',
        'title',
        'relation',
        'full_name',
        'father_name',
        'village_area',
        'post_office',
        'post_code',
        'district',
        'police_station',
        'country',
        'pass_no',
        'issue_date',
        'publish_date',
        'issued_at',
        'status',
        'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'publish_date' => 'date',
    ];
}
