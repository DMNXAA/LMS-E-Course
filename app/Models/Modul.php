<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    public function kursus() {
        return $this->belongsTo(Kursus::class);
    }
}
