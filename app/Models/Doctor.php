<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'doctors';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'speciality_id',
        'user_id',
        'doctor_number',
        'full_name',
        'father_name',
        'mother_name',
        'mobile_number',
        'email',
        'date_of_birth',
        'age',
        'blood_group',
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

    public function getSpeciality(){
        return $this->hasOne(DoctorSpeciality::class,'id','speciality_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
