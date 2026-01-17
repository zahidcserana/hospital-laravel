<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Diagnosis extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'diagnoses';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'patient_id',
        'icd_name',
        'type',
        'status',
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
}
