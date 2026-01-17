<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClinicalEvaluation extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'clinical_evaluations';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'patient_id',
        'parameter_id',
        'values',
        'notes',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getParameters(){
        return $this->hasOne(ClinicalEvaluationParameters::class,'id','parameter_id');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
