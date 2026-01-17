<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrnSerial extends Model
{
    public $timestamps = true;

    protected $table = 'grn_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
