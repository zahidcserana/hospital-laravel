<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdrSerial extends Model
{
    public $timestamps = true;

    protected $table = 'idr_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
