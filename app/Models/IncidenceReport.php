<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncidenceReport extends Model
{
    use SoftDeletes;
    public $timestamps = true;

    protected $table = 'incidence_reports';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date_of_report',
        'place',
        'time',
        'reporting_person',
        'report_type',
        'report_description',
        'recommendation',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function getReportingPerson(){
        return $this->hasOne(User::class,'id','reporting_person');
    }

    public function getCreatedBy(){
        return $this->hasOne(User::class,'id','created_by');
    }

    public function getUpdatedBy(){
        return $this->hasOne(User::class,'id','updated_by');
    }
}
