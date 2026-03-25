<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public function medecin() {
        return $this->belongsTo(User::class, 'medecin_id');
    }}
