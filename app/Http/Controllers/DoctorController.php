<?php

namespace App\Http\Controllers;

use App\Models\ClinicalDrug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;
use Carbon\Carbon;
use Illuminate\Database\QueryException; // Import the QueryException class

class DoctorController extends Controller
    {
    public function storeClinicalDrug(Request $request)
    {
        ClinicalDrug::create($request->all());
        return response()->json(['success' => true]);
    }
    
    public function getClinicalDrugs($patientId)
    {
        $drugs = ClinicalDrug::where('patient_id', $patientId)->get();
        return response()->json($drugs);
    }
    
    public function updateClinicalDrug(Request $request, $id)
    {
        $drug = ClinicalDrug::find($id);
        $drug->update($request->all());
        return response()->json(['success' => true]);
    }
    
    public function deleteClinicalDrug($id)
    {
        ClinicalDrug::destroy($id);
        return response()->json(['success' => true]);
    }
}
