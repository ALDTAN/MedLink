<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patients;
use App\Models\InvestigationHistory;
use Barryvdh\DomPDF\Facade\Pdf;

class MedicalReportController extends Controller
{
    public function index(Request $request)
    {
        $patient = null;
        $notFound = false;

        if ($request->has('name')) {
            $name = $request->input('name');
            $patient = Patients::where('name', 'like', "%{$name}%")->first();

            if (!$patient) {
                $notFound = true;
            }
        }

        return view('medical.index', compact('patient', 'notFound'));
    }

public function print(Request $request)
{
    $data = [
        'name' => $request->input('name'),
        'address' => $request->input('address'),
        'treatment' => $request->input('treatment'),
        'date1' => $request->input('date1'),
        'date2' => $request->input('date2'),
        'amount' => $request->input('amount')
    ];

    $pdf = Pdf::loadView('medical.print', $data);

    return $pdf->stream('medical_report.pdf'); // Or use `->download()` to force download
}
}
