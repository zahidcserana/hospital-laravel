<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InterDepartmentRequisition extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'inter_department_requisitions';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'requisition_number',
        'requisition_date',
        'requested_by',
        'department_id',
        'branch_id',
        'store_id',
        'expected_delivery_date',
        'remarks',
        'admin_recommendation',
        'facility_director_approval',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getRequestedBy(){
        return $this->hasOne(User::class,'id','requested_by');
    }

    public function getDepartment(){
        return $this->hasOne(Department::class,'id','department_id');
    }

    public function getBranch(){
        return $this->hasOne(Branch::class,'id','branch_id');
    }

    public function getStore(){
        return $this->hasOne(Store::class,'id','store_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }

    public function getInterDepartmentRequisitionItems(){
        return $this->hasMany(InterDepartmentRequisitionItems::class,'requisition_id');
    }

    public function getTempInterDepartmentRequisitionItems(){
        return $this->hasMany(TempInterDepartmentRequisitionItems::class,'requisition_id');
    }
}
