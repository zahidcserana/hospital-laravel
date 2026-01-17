<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpSerials extends Model
{
    public $timestamps = true;

    protected $table = 'op_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'date',
        'serial'
    ];
}
