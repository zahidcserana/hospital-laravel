<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'suppliers';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'code',
        'name',
        'email',
        'mobile',
        'division_id',
        'district_id',
        'upazila_id',
        'postal_code',
        'address',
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

    public function getUpazila(){
        return $this->hasOne(Upazila::class,'upazila_id','upazila_id');
    }

    public function getSupplierContacts(){
        return $this->hasMany(SupplierContact::class,'supplier_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
