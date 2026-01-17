<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryUsage extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'inventory_usages';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'usage_date',
        'patient_id',
        'department_id',
        'product_id',
        'usage_type',
        'product_quantity',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getPatient(){
        return $this->hasOne(Patients::class,'id','patient_id');
    }

    public function getDepartment(){
        return $this->hasOne(Department::class,'id','department_id');
    }

    public function getProduct(){
        return $this->hasOne(Product::class,'id','product_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
