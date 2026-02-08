<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduk';

    protected $guarded = [];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function complaints() {
        return $this->hasMany(Complaint::class);
    }
}
