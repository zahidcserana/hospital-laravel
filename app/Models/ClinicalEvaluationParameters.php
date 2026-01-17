<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClinicalEvaluationParameters extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'clinical_evaluation_parameters';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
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
