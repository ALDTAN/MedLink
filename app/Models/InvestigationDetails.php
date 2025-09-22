<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestigationDetails extends Model
{
    use HasFactory;
        protected $guarded=[];
public function patient() {
    return $this->belongsTo(Patients::class, 'patient_id');
}

public function appointment() {
    return $this->belongsTo(Appoinment::class, 'appointment_id');
}

}
