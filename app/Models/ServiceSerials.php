<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSerials extends Model
{
    public $timestamps = true;

    protected $table = 'service_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
