<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visits extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'visits';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'patient_id',
        'doctor_id',
        'billing_id',
        'visit_category',
        'op_number',
        'referred_by',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getDoctor(){
        return $this->hasOne(Doctor::class,'id','doctor_id');
    }

    public function getReferredBy(){
        return $this->hasOne(Doctor::class,'id','referred_by');
    }

    public function getPatient(){
        return $this->hasOne(Patients::class,'id','patient_id');
    }

    public function getBilling(){
        return $this->hasOne(Billing::class,'id','billing_id');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
