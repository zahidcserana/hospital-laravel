<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patients extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'patients';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'patient_number',
        'full_name',
        'father_name',
        'mother_name',
        'mobile_number',
        'email',
        'date_of_birth',
        'age',
        'gender',
        'marital_status',
        'birth_country',
        'country',
        'nationality',
        'division_id',
        'district_id',
        'upazila_id',
        'postal_code',
        'address',
        'nid',
        'religion',
        'occupation',
        'referred',
        'profile_image',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getDivision(){
        return $this->hasOne(Division::class,'division_id','division_id');
    }

    public function getDistrict(){
        return $this->hasOne(District::class,'district_id','district_id');
    }

    public function getVisits(){
        return $this->hasMany(Visits::class,'patient_id','id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }

    public function facesheet(){
        return $this->hasOne(PatientAdmission::class)->latest();
    }
}
