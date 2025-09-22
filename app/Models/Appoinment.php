<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appoinment extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $table = 'appoinments';

    public function investigation_details()
    {
        $currentDate = now()->toDateString(); 

        return $this->hasMany(InvestigationDetails::class, 'patient_id')
            ->where('channel_date', $currentDate);    }

            public function patient()
            {
                return $this->belongsTo(Patients::class, 'patient_id', 'id');
            }
            


}
