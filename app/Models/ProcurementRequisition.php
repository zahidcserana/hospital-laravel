<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementRequisition extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'procurement_requisitions';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'requisition_number',
        'requisition_date',
        'remarks',
        'store_manager_approval',
        'facility_director_approval',
        'procurement_executive_ho_approval',
        'procurement_manager_ho_approval',
        'is_active',
        'status',
        'is_partially_processed',
        'branch_id',
        'store_id',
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

    public function getRequisitionItems(){
        return $this->hasMany(ProcurementRequisitionItems::class,'requisition_id');
    }

    public function getTempRequisitionItems(){
        return $this->hasMany(TempRequisitionItems::class,'requisition_id');
    }
}
