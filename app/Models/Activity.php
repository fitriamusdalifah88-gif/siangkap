<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $guarded = ['id'];
    function arrival() { return $this->belongsTo(Arrival::class); }
}
