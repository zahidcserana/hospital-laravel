<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierContact extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'supplier_contacts';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'supplier_id',
        'contact_person_name',
        'contact_person_email',
        'contact_person_mobile',
        'contact_person_designation',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getSupplier(){
        return $this->hasOne(Supplier::class,'id','supplier_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
