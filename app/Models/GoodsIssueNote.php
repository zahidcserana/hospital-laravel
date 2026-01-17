<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsIssueNote extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'goods_issue_notes';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'issue_date',
        'issue_number',
        'issued_by',
        'requisition_id',
        'requisition_number',
        'department_id',
        'branch_id',
        'store_id',
        'remarks',
        'status',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getIssueddBy(){
        return $this->hasOne(User::class,'id','issued_by');
    }

    public function getInterDepartmentRequisition(){
        return $this->hasOne(InterDepartmentRequisition::class,'requisition_id');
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

    public function getIssueItems(){
        return $this->hasMany(GoodsIssueNoteItems::class,'issue_id');
    }
}
