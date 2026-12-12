<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccineDetails extends Model
{
    use HasFactory;

    protected $fillable=[
        'certificate_no',
        'nid',
        'passport_no',
        'nationality',
        'name',
        'dob',
        'url',
        'gender',
        'date_of_vaccine_1',
        'name_of_vaccine_1',
        'date_of_vaccine_2',
        'name_of_vaccine_2',
        'date_of_vaccine_3',
        'name_of_vaccine_3',
        'vaccination_center',
        'vaccinated_by',
        'created_by',
    ];
}
