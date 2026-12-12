<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApostileDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'front_page',
        'back_page',
        'date',
        'apostile_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function apostille()
    {
        return $this->belongsTo(Apostille::class, 'apostile_id');
    }

    public function sections()
    {
        return $this->hasMany(ApostileDocumentSection::class, 'apostile_document_id');
    }
}
