<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrescriptionItems extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'prescription_items';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'patient_id',
        'prescription_id',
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
