<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InterDepartmentRequisitionItems extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'inter_department_requisition_items';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'requisition_id',
        'product_id',
        'category_id',
        'brand_id',
        'unit_id',
        'product_specification',
        'quantity',
        'reason_for_requisition',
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

    public function getInterDepartmentRequisition(){
        return $this->belongsTo(InterDepartmentRequisition::class, 'issue_id', 'id');
    }

    public function getItemPresentStock(){
        $item_stock = Inventory::where('product_id', $this->product_id)->sum('quantity');
        return $item_stock;
    }
}
