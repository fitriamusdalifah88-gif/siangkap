<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $guarded = ['id'];
    public function arrival() { return $this->belongsTo(Arrival::class); }
}
