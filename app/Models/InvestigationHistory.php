<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestigationHistory extends Model
{
    use HasFactory;
    protected $guarded=[];
// In InvestigationDetails.php
    public function patient() {
        return $this->belongsTo(Patients::class, 'patient_id');
    }
    


}
