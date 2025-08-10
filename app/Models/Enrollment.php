<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function kursus() {
        return $this->belongsTo(Kursus::class);
    }
}
