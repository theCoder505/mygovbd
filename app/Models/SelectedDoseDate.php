<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelectedDoseDate extends Model
{
    use HasFactory;

    protected $fillable=['date_1','date_2','date_3'];
}
