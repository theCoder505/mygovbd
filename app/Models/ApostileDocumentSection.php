<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApostileDocumentSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'apostile_document_id',
        'section_type',
        'dsb_sign_image',
        'date',
        'name',
        'designation',
        'location',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function document()
    {
        return $this->belongsTo(ApostileDocument::class, 'apostile_document_id');
    }
}
