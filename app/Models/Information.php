<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Information extends Model
{
    use HasFactory;

    protected $fillable=['certificate_no',
    'nid',
    'birth_certificate',
    'certificate_no',
    'nid',
    'birth_certificate',
    'passport',
    'name',
    'nationality',
    'dob',
    'gender_id',
    'date_of_dose1',
    'name_of_dose1',
    'date_of_dose2',
    'name_of_dose2',
    'date_of_dose3',
    'name_of_dose3',
    'hospital_id',
    'total_dose',
    'url',
    'created_at',
    'created_by'];
    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id');
    }
    public function gender(){
        return $this->belongsTo(Gender::class,'gender_id','id');
    }

    public function nameofdose1(){
        return $this->belongsTo(Vaccine::class,'name_of_dose1','id');
    }

    public function nameofdose2(){
        return $this->belongsTo(Vaccine::class,'name_of_dose2','id');
    }
    public function nameofdose3(){
        return $this->belongsTo(Vaccine::class,'name_of_dose3','id');
    }
}
