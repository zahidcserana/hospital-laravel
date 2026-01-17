<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsReceiveNoteItems extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'goods_receive_note_items';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'receive_id',
        'category_id',
        'brand_id',
        'product_id',
        'unit_id',
        'purchased_price',
        'challan_quantity',
        'physical_quantity',
        'challan_no',
        'challan_date',
        'supplier_id',
        'supplier_contact_id',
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

    public function getSupplier(){
        return $this->hasOne(Supplier::class,'id','supplier_id');
    }

    public function getSupplierContact(){
        return $this->hasOne(SupplierContact::class,'id','supplier_contact_id');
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

    public function getGoodsReceiveNote(){
        return $this->belongsTo(GoodsReceiveNote::class);
    }
}
