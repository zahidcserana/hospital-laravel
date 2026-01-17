<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'prescriptions';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'patient_id',
        'date',
        'is_current',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getPrescriptionItems(){
        return $this->hasMany(PrescriptionItems::class,'prescription_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
