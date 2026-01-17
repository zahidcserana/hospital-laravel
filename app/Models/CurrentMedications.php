<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurrentMedications extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'current_medications';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'patient_id',
        'past_history_id',
        'name_of_medicine',
        'dose',
        'total_units',
        'type',
        'morning',
        'afternoon',
        'evening',
        'night',
        'af_bf',
        'start_date',
        'duration',
        'units',
        'notes',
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
