<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrnSerial extends Model
{
    public $timestamps = true;

    protected $table = 'prn_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
