<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsReceiveNote extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'goods_receive_notes';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'branch_id',
        'store_id',
        'requisition_id',
        'requisition_number',
        'issue_id',
        'issue_number',
        'goods_recieve_number',
        'goods_recieve_date',
        'remarks',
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

    public function getRequisition(){
        return $this->hasOne(ProcurementRequisition::class,'requisition_id');
    }

    public function getIssue(){
        return $this->hasOne(ProcurementIssueNote::class,'issue_id');
    }

    public function getRecieveItems(){
        return $this->hasMany(GoodsReceiveNoteItems::class,'receive_id');
    }
}
