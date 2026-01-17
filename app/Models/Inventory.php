<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'inventories';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'branch_id',
        'store_id',
        'product_id',
        'supplier_id',
        'batch',
        'quantity',
        'unit_price',
        'total_price',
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

    public function getBranch(){
        return $this->hasOne(Branch::class,'id','branch_id');
    }

    public function getStore(){
        return $this->hasOne(Store::class,'id','store_id');
    }

    public function getSupplier(){
        return $this->hasOne(Supplier::class,'id','supplier_id');
    }

    public function getProduct(){
        return $this->hasOne(Product::class,'id','product_id');
    }
}
