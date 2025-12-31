<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arrival extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Semua kolom boleh diisi kecuali ID

    // Relasi: Satu kedatangan dimiliki satu user (agen)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu kedatangan punya banyak aktivitas (SOF)
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    // Relasi: Satu kedatangan punya banyak crew
    public function crews()
    {
        return $this->hasMany(Crew::class);
    }

    // Relasi: Satu kedatangan punya banyak cargo
    public function cargos()
    {
        return $this->hasMany(Cargo::class);
    }
}