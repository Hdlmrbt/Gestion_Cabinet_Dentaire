<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RendezVous extends Model
{
    use HasFactory;
    protected $table = 'rendez_vous';
    protected $fillable = ['patient_id', 'date', 'heure', 'motif' , 'status'];

    //relation avec le patient
    public function patient()
{
    return $this->belongsTo(User::class, 'patient_id');
}

}