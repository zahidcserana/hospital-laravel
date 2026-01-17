<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempInterDepartmentRequisitionItems extends Model
{
    public $timestamps = true;

    protected $table = 'temp_inter_department_requisition_items';

    protected $guarded = ['id'];

    protected $fillable = [
        'requisition_id',
        'requisition_number',
        'branch_id',
        'store_id',
        'category_id',
        'brand_id',
        'product_id',
        'unit_id',
        'quantity',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }

    public function getRequisition(){
        return $this->hasOne(InterDepartmentRequisition::class,'id','requisition_id');
    }

    public function getProduct(){
        return $this->hasOne(Product::class,'id','product_id');
    }


    public function getUnit(){
        return $this->hasOne(Unit::class,'id','unit_id');
    }

    public function getBrand(){
        return $this->hasOne(Brand::class,'id','brand_id');
    }

    public function getCategory(){
        return $this->hasOne(Category::class,'id','category_id');
    }
}
