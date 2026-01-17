<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillingItems extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'billing_items';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'billing_id',
        'patient_id',
        'service_id',
        'unit_price',
        'quantity',
        'subtotal',
        'discount',
        'total',
        'is_paid',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getPatient(){
        return $this->hasOne(Patients::class,'id','patient_id');
    }

    public function getService(){
        return $this->hasOne(Services::class,'id','service_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
