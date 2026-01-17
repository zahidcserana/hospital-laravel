<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Services extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'services';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'service_code',
        'name',
        'description',
        'unit',
        'charge',
        'service_status',
        'package_type',
        'package_details',
        'product_type',
        'department_id',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getDepartment(){
        return $this->hasOne(Department::class,'id','department_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
