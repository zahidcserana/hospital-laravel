<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'products';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'code',
        'name',
        'description',
        'supplier_id',
        'unit_id',
        'brand_id',
        'category_id',
        'expiry_date',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getSupplier(){
        return $this->hasOne(Supplier::class,'id','supplier_id');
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

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
