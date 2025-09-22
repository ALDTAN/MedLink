<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Patients;
use App\Models\Appoinment;
use App\Models\InvestigationDetails;
use PDF;
use Carbon\Carbon;

class AppointmentController extends Controller
{
     /**
    * Create a new controller instance.
    *
    * @return void
    */
   public function __construct()
   {
       $this->middleware('auth');
   }

   /**
    * Show the application dashboard.
    *
    * @return \Illuminate\Contracts\Support\Renderable
    */
    public function view()
    {

        $patients =  DB::table('patients')
        ->select('patients.*')
        ->where('patients.status' , '=', '0')
        ->get();

        return view('appointmentAddView',['patients' => $patients]);

    }
       public function barcodeAppoiment(Request $request)
{
    try {
        // Validate the request data
        $request->validate([
            'barcode' => 'required|string|max:255',
        ], [
            'barcode.required' => 'This barcode is not found',
        ]);

        // Retrieve the barcode from the request
        $barcode = $request->input('barcode');
        $currentDate = Carbon::today();
        $currentTime = Carbon::now();
        $sixHoursAgo = Carbon::now()->subHours(6);

        // Check if the patient exists in the database
        $patientExists = Patients::where('id', $barcode)->exists();

        if (!$patientExists) {
            return redirect()->back()->with('error', 'Patient not found.');
        }

        // Check if there is an existing appointment within the last 6 hours
        $existingAppointment = Appoinment::where('patient_id', $barcode)
                                          ->where('appdateTime', '>=', $sixHoursAgo)
                                          ->exists();

        if ($existingAppointment) {
            return redirect()->route('view_patient_details', ['id' => $barcode])->with('success', 'Appointment Successfully Saved!');
        }

        // Generate the appointment number
        $app_no = Appoinment::whereDate('date', $currentDate)
                             ->max('appointment_no');
        $appointment_no = $app_no ? $app_no + 1 : 1;

        // Create the appointment data
        $data = [
            'appointment_no' => $appointment_no,
            'patient_id' => $barcode,
            'date' => $currentDate,
            'appdateTime' => $currentTime,
            'status' => '0',
        ];

        // Save the appointment
        Appoinment::create($data);

        return redirect()->route('view_patient_details', ['id' => $barcode])->with('success', 'Appointment Successfully Saved!');
    } catch (ModelNotFoundException $e) {
        return redirect()->back()->with('error', 'Patient not found.');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'An error occurred.');
    }
}
public function handleAjaxRequest(Request $request)
{

    $comment = $request->input('comment');
    $investigation = $request->input('investigation');
    $treatment = $request->input('treatment');

    $tableData = json_decode($request->input('tableData'), true);
    $tableoutData = json_decode($request->input('tableOutData'), true);
    $tableMedical = json_decode($request->input('tableMedical'), true);
    $tableInvesti = json_decode($request->input('tableInvesti'), true);

    $id = $request->input('uid');
    $patients =  DB::table('patients')
    ->select('patients.*', DB::raw('titles.id as title'))
    ->leftjoin('titles','patients.title','=','titles.id')
    ->where('patients.id' , '=', $id)
    ->get();
    return view('test2',['treatment' => $treatment, 'comment' => $comment, 'investigation' => $investigation,'patients' =>$patients,'tableData' =>$tableData,'tableoutData'=>$tableoutData,'tableMedical'=>$tableMedical,'tableInvesti'=>$tableInvesti]);

    
}
public function history($id){

    return view('his',['id' => $id]);

}
    public function  appointment_list()
    {
        $currentDate = Carbon::today();

        $appointment_list =  DB::table('appoinments')
        ->select('appoinments.*', DB::raw('patients.name as patientname'))
        ->leftjoin('patients','appoinments.patient_id','=','patients.id')
        ->where('appoinments.date' , '=', $currentDate)
        ->where('patients.status' , '=', '0')
        ->where('appoinments.active' , '=', '0')
        ->paginate(10);

        return view('appointmentListView',['appointment_list' => $appointment_list]);
    }

public function add($id)
{
    try {
        $currentDate = Carbon::today();
        $currentTime = Carbon::now();

        $sixHoursAgo = Carbon::now()->subHours(6);

        $existingAppointment = Appoinment::where('patient_id', $id)
                                          ->where('appdateTime', '>=', $sixHoursAgo)
                                          ->exists();

        if ($existingAppointment) {
        return redirect()->route('view_patient_details', ['id' => $id])->with('success', 'Appointment Successfully Saved!');
        }

        $app_no = Appoinment::whereDate('date', $currentDate)
                             ->max('appointment_no');
        $appointment_no = $app_no ? $app_no + 1 : 1;

        $data = [
            'appointment_no' => $appointment_no,
            'patient_id' => $id,
            'date' => $currentDate,
            'appdateTime' => $currentTime,
            'status' => '0',
        ];

        Appoinment::create($data);

        return redirect()->route('view_patient_details', ['id' => $id])->with('success', 'Appointment Successfully Saved!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Appointment Inserting Error...! ');
    }
}


public function  waitingList()
{
    $currentDate = Carbon::today();

    $waiting_list =  DB::table('appoinments')
    ->select('appoinments.*', DB::raw('patients.name as patientname'))
    ->leftjoin('patients','appoinments.patient_id','=','patients.id')
    ->where('appoinments.status' , '=', "0")
    ->where('appoinments.date' , '=', $currentDate)
    ->where('patients.status' , '=', '0')
    ->where('appoinments.active' , '=', '0')
     ->paginate(10);

    return view('appointmentWaitingList',['waiting_list' => $waiting_list]);
}

public function cancel($id){
    
    $currentDate = Carbon::today();
    DB::table('appoinments')
    ->where('date', $currentDate)
    ->where('appointment_no', $id)
    ->update(['active' => '1']);

    // Redirect back to the previous page
    return back();
}

public function finishedList()
{
    $currentDate = Carbon::today();

    $finished_list = DB::table('appoinments')
        ->select('appoinments.*', 'patients.name as patientname')
        ->leftJoin('patients', 'appoinments.patient_id', '=', 'patients.id')
        ->where('appoinments.status', '=', "1")
        ->where('appoinments.date', '=', $currentDate)
        ->where('patients.status', '=', '0')
        ->where('appoinments.active', '=', '0')
        ->paginate(10);

    return view('appointmentFinishedList', ['finished_list' => $finished_list]);
}



public function finished(Request $request)

{

    $currentDate = Carbon::today();

$nextVisitDate = date('Y-m-d', strtotime($request->next_visit_date));

    $date =  DB::table('appoinments')
        ->select('appoinments.*')
        ->where('appoinments.patient_id' , '=', $request->patient_id)
        ->where('appoinments.date' , '=', $currentDate)->first();
        $channel_date = $date->date;
// Check if an entry already exists for the patient and channel_date
$existingEntry = InvestigationDetails::where('patient_id', $request->patient_id)
    ->where('channel_date', $channel_date)
    // Add other relevant criteria here
    ->first();

if (!$existingEntry) {
    // If the entry does not exist, create and save a new instance
    $data = [
        'patient_id' => $request->patient_id,
        'treatment' => $request->treatment,
        'next_visit_date' => $nextVisitDate,
        'amount' => $request->amount,
        'comment' => $request->comment,
        'investigation_details' => $request->investigation_details,
        'channel_date' => $channel_date,
                'Doctoramount' =>$request->Doctoramount,

    ];

    InvestigationDetails::create($data);
}
else {
    // If the entry exists, update its attributes
    $existingEntry->update([
        'amount' => $request->amount,
        'comment' => $request->comment,
        'investigation_details' => $request->investigation_details,
        'channel_date' => $channel_date,
        'Doctoramount' => $request->Doctoramount,
        // Add more attributes to update if necessary
    ]);
}
    
    
$opdDrugs = $request->input('opdid');
$doses = $request->input('opddose');
$periods = $request->input('opdperiod');
$terms = $request->input('termsOPD');

if (!is_null($opdDrugs) && (is_array($opdDrugs) || is_object($opdDrugs))) {
    foreach ($opdDrugs as $key => $opdDrug) {
        // Check if the drug entry already exists for the same patient and date
        $existingEntry = DB::table('reccomanded_opd_drugs')
            ->where('patient_id', $request->patient_id)
            ->where('appointment_date', $currentDate)
            ->where('drug', $opdDrug)
            ->first();

        if (!$existingEntry) {
            // If the entry does not exist, insert the data into the database
            DB::table('reccomanded_opd_drugs')->insert([
                'appointment_date' => $currentDate,
                'patient_id' => $request->patient_id,
                'drug' => $opdDrug,
                'dose' => $doses[$key],
                'period' => $periods[$key],
                'terms' => $terms[$key],
                // Add other fields as needed
            ]);
        }
    }
}


$outsideDrugs = $request->input('outsideid');
$outsidedose = $request->input('outsidedose');
$outsideperiod = $request->input('outsideperiod');
$outterms = $request->input('outterms');

if (!is_null($outsideDrugs) && (is_array($outsideDrugs) || is_object($outsideDrugs))) {
    foreach ($outsideDrugs as $key => $outDrug) {
        // Check if the drug entry already exists for the same patient and date
        $existingEntry = DB::table('reccomanded_outside_drugs')
            ->where('patient_id', $request->patient_id)
            ->where('appointment_date', $currentDate)
            ->where('drug', $outDrug)
            ->first();

        if (!$existingEntry) {
            // If the entry does not exist, insert the data into the database
            DB::table('reccomanded_outside_drugs')->insert([
                'appointment_date' => $currentDate,
                'patient_id' => $request->patient_id,
                'drug' => $outDrug,
                'dose' => $outsidedose[$key],
                'period' => $outsideperiod[$key],
                'terms' => $outterms[$key],
                // Add other fields as needed
            ]);
        }
    }
}

    
    
// Get the data from the request
$investi = $request->input('invid');

// Loop through the data and save to the database using the Query Builder
if (!is_null($investi) && (is_array($investi) || is_object($investi))) {
    foreach ($investi as $key => $inves) {
        // Check if the investigation entry already exists for the same patient and date
        $existingEntry = DB::table('investigation_histories')
            ->where('patient_id', $request->patient_id)
            ->where('appointment_date', $currentDate)
            ->where('investtigation', $inves)
            ->first();

        if (!$existingEntry) {
            // If the entry does not exist, insert the data into the database
            DB::table('investigation_histories')->insert([
                'investtigation' => $inves,
                'patient_id' => $request->patient_id,
                'appointment_date' => $currentDate,
            ]);
        }
    }
}

    
$meditest = $request->input('medid');

if (!is_null($meditest) && (is_array($meditest) || is_object($meditest))) {
    // Loop through the data and save to the database using the Query Builder
    foreach ($meditest as $key => $medtest) {
        // Check if the medical test entry already exists for the same patient and date
        $existingEntry = DB::table('medical_test')
            ->where('patient_id', $request->patient_id)
            ->where('appointment_date', $currentDate)
            ->where('medical_test', $medtest)
            ->first();

        if (!$existingEntry) {
            // If the entry does not exist, insert the data into the database
            DB::table('medical_test')->insert([
                'medical_test' => $medtest,
                'patient_id' => $request->patient_id,
                'appointment_date' => $currentDate,
                // Add other fields as needed
            ]);
        }
    }
}



$Appoinment = [
    'status' => 1
];

DB::table('appoinments')
    ->where('patient_id', $request->patient_id)
    ->where('date', $currentDate)
    ->update($Appoinment);



    $appoinments =  DB::table('appoinments')
    ->select('appoinments.*', DB::raw('patients.name as patientname'),DB::raw('patients.id as patientid'))
    ->leftjoin('patients','appoinments.patient_id','=','patients.id')
    ->where('appoinments.status' , '=', '0')
    ->where('appoinments.date' , '=', $currentDate)
    ->get();
    
    
    $id = $request->input('patient_id');



        $drug_history = DB::table('reccomanded_opd_drugs')
        ->select('drug', 'dose','period','terms')
        ->where('appointment_date', $currentDate)
        ->where('patient_id', $id)
        ->get();


                $patients =  DB::table('patients')
        ->select('patients.*')
        ->where('patients.id' , $id)
        ->get();
        $amount = $request->amount;
        $Doctoramount = $request->Doctoramount;
$total=$amount+ $Doctoramount;
$appId=DB::table('appoinments')
->where('patient_id', $request->patient_id)
->where('date', $currentDate)
->get();


     return view('opd_report', ['opdReport' => $drug_history, 'patients' => $patients, 'amount' => $amount, 'appoi'=>$appId,'Doctoramount'=>$Doctoramount,'total'=>$total]);

try {
    return redirect()->back()->with('success', 'Appointment Finished Successfully Updated ..!');

} catch (Exception $e) {

    return redirect()->back()->with('error', 'Appointment Finished Updated Error ..!');
}
}
}
