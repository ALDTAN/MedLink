<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicalDrug extends Model
{
    use HasFactory;
    protected $fillable = ['patient_id', 'drug_name', 'dose', 'terms', 'amount'];
}
