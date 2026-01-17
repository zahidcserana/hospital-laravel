<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IpdBilling extends Model
{
    use SoftDeletes;
    public $timestamps = true;
    protected $table = 'ipd_billings';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'billing_number',
        'patient_id',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getPatient(){
        return $this->hasOne(Patients::class,'id','patient_id');
    }

    public function referedDoctor(){
        return $this->hasOne(Doctor::class,'id','doctor_id');
    }

    public function getBillingItems(){
        return $this->hasMany(IpdBillingItem::class,'billing_id', 'id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
