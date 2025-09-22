<?php

namespace App\Http\Controllers;
use App\Models\RecommendedMedicalTest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Appoinment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\InvestigationDetails;
use App\Models\DiagnosticCategory;
use App\Models\Drugs;
use App\Models\InvestigationHistory;
use App\Models\MedicalTest;
use App\Models\Patients;
use App\Models\reccomandedOpdDrug;
use App\Models\reccomandedOutsideDrugs;
use App\Models\terms;
use App\Models\User;
use App\Models\period;
use Illuminate\Database\QueryException; 
use Illuminate\Validation\ValidationException;

use Exception;

class HomeController extends Controller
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
public function index()
{
    try {
        $currentDate = Carbon::today();
// Add appointment chart data (last 6 months)
$chartLabels = collect();
$appointmentCounts = collect();

for ($i = 5; $i >= 0; $i--) {
    $date = now()->subMonths($i);
    $label = $date->format('M Y'); // eg: Jan 2024

    $count = Appoinment::whereMonth('date', $date->month)
        ->whereYear('date', $date->year)
        ->count();

    $chartLabels->push($label);
    $appointmentCounts->push($count);
}
$investigationDel = InvestigationDetails::with(['patient', 'appointment'])
    ->where('channel_date', $currentDate)
    ->latest()
    ->take(6)
    ->get();


        $appointments = Appoinment::with('patient')
            ->select('appoinments.*', 'patients.name as patientname', 'patients.id as patientid')
            ->leftJoin('patients', 'appoinments.patient_id', '=', 'patients.id')
            ->where('appoinments.status', '=', '0')
            ->where('appoinments.date', '=', $currentDate)
            ->where('patients.status', '=', '0')
            ->where('appoinments.active', '=', '0')
            ->get();

        $waiting_count = Appoinment::where('status', '=', '0')
            ->whereDate('date', $currentDate)
            ->whereHas('patient', function ($query) {
                $query->where('status', '=', '0');
            })
            ->count();

        $completed_count = Appoinment::where('status', '=', '1')
            ->whereDate('date', $currentDate)
            ->whereHas('patient', function ($query) {
                $query->where('status', '=', '0');
            })
            ->count();


        $patient_count = Patients::where('status', '=', '0')->count();
        $drug_count = Drugs::where('status', '=', '0')->count();

            return view('newDoctorScreen', compact(
    'appointments', 'waiting_count', 'completed_count', 'patient_count', 'drug_count',
    'chartLabels', 'appointmentCounts','investigationDel'
));

    } catch (Exception $e) {
        return back()->with('error', 'An unexpected error occurred.');
    } catch (QueryException $e) {
        return back()->with('error', 'Database error.');
    }
}

    
        public function helps(){
        return view('help');
    }
            public function addAppoinmentWithId()
    {
        // Total patients
    $totalPatients = Patients::count();

    // Users registered today
    $todayUsers = Patients::whereDate('created_at', Carbon::today())->count();

    // Appointments created today for existing users
    $todayAppointments = Appoinment::whereDate('created_at', Carbon::today())
                            ->whereHas('patient') 
                            ->count();

    return view('addAppoiment', compact(
        'totalPatients',
        'todayUsers',
        'todayAppointments'
    ));
    }
    public function view_patient_details($id)
    {

        try {

            $currentDate = Carbon::today();
            $diagnostic_categories =  DiagnosticCategory::all()->where('status', '=', '0');

            $patientDtl =  Patients::select('patients.*', 'titles.title as title')->leftJoin('titles', 'patients.title', '=', 'titles.id')->where('patients.id', '=', $id)->get();

            $investigationDel =  InvestigationDetails::all()->where('patient_id', '=', $id)->where('channel_date', '=', $currentDate);
            $investigationDellast =  InvestigationDetails::all()->where('patient_id', '=', $id);

            $drugs =  Drugs::all()->where('status', '=', '0');

            $medical_tests =  MedicalTest::all()->where('status', '=', '0');

            $names = Patients::all()->where('status', '=', '0')->pluck('name', 'id');
            $investigation_historylast =  InvestigationHistory::all()->where('patient_id', '=', $id);
            $investigation_history =  InvestigationHistory::all()->where('patient_id', '=', $id)->where('appointment_date', '=', $currentDate);

            $reccomanded_opd_drugs =  reccomandedOpdDrug::where('patient_id', '=', $id)->where('appointment_date', '=', $currentDate)->get(['drug', 'dose', 'period',  'terms','appointment_date']);

            $latestDate = reccomandedOpdDrug::where('patient_id', $id)
                ->orderByDesc('appointment_date')
                ->value('appointment_date');
            
            $reccomanded_outside_drugs_latest = reccomandedOpdDrug::where('patient_id', $id)
                ->where('appointment_date', $latestDate)
                ->get(['drug', 'dose', 'period', 'terms', 'appointment_date']);
    
            $reccomanded_outside_drugs =  reccomandedOutsideDrugs::where('patient_id', '=', $id)->where('appointment_date', '=', $currentDate)->get(['drug', 'dose', 'period', 'terms', 'appointment_date']);
            $reccomanded_medical_test =  RecommendedMedicalTest::all()->where('patient_id', '=', $id)->where('appoinment_date', '=', $currentDate);

            $terms = terms::all();
            $rinvestigationDel_show = collect([$investigationDellast->last()]);
            $investigation_history_show =collect([$investigation_historylast->last()]);

            return view('newPatientDashBoardv1', ['diagnostic_categories' => $diagnostic_categories, 'patientDtl' => $patientDtl, 'drugs' => $drugs, 'names' => $names, 'medical_tests' => $medical_tests, 'investigationDel' => $investigationDel, 'investigation_history' => $investigation_history, 'reccomanded_opd_drugs' => $reccomanded_opd_drugs, 'reccomanded_outside_drugs' => $reccomanded_outside_drugs, 'reccomanded_medical_test' => $reccomanded_medical_test, 'terms'=>$terms,'investigation_history_show'=>$investigation_history_show,'rinvestigationDel_show'=>$rinvestigationDel_show,'reccomanded_outside_drugs_latest'=>$reccomanded_outside_drugs_latest]);
        } catch (QueryException $ex) {
            $errorMessage = $ex->getMessage();
            return back()->with('error', 'Database error...! ');
        }catch (Exception $ex) {
            return back()->with('error', 'An unexpected error occurred. Please try again later.');
        }
    }
    public function view_appoiment_details($channel_date, $patient_id)
    {
        try {
            $diagnostic_categories = DiagnosticCategory::where('status', '=', '0')->get();
    
            $patientDtl = Patients::select('patients.*', 'titles.title as title')
                ->leftJoin('titles', 'patients.title', '=', 'titles.id')
                ->where('patients.id', '=', $patient_id)
                ->get();
    
            $investigationDel = InvestigationDetails::where('patient_id', '=', $patient_id)
                ->where('channel_date', '=', $channel_date)
                ->get();
            $rinvestigationDel_show = $investigationDel;
    
            $drugs = Drugs::where('status', '=', '0')->get();
    
            $medical_tests = MedicalTest::where('status', '=', '0')->get();
    
            $names = Patients::where('status', '=', '0')->pluck('name', 'id');
    
            $investigation_history = InvestigationHistory::where('patient_id', '=', $patient_id)
                ->where('appointment_date', '=', $channel_date)
                ->get();
            $investigation_history_show = $investigation_history;
    
            $reccomanded_opd_drugs = reccomandedOpdDrug::where('patient_id', '=', $patient_id)
                ->where('appointment_date', '=', $channel_date)
                ->get();
    
            $reccomanded_outside_drugs = reccomandedOutsideDrugs::where('patient_id', '=', $patient_id)
                ->where('appointment_date', '=', $channel_date)
                ->get();
    
            $reccomanded_medical_test = RecommendedMedicalTest::where('patient_id', '=', $patient_id)
                ->where('appointment_date', '=', $channel_date)
                ->get();
            $reccomanded_medical_test_show = $reccomanded_medical_test;
    
            $terms = Terms::all();
            $periods = Period::all();
    
            return view('newPatientDashBoardv1', [
                'diagnostic_categories' => $diagnostic_categories,
                'patientDtl' => $patientDtl,
                'drugs' => $drugs,
                'names' => $names,
                'medical_tests' => $medical_tests,
                'investigationDel' => $investigationDel,
                'investigation_history' => $investigation_history,
                'reccomanded_opd_drugs' => $reccomanded_opd_drugs,
                'reccomanded_outside_drugs' => $reccomanded_outside_drugs,
                'reccomanded_medical_test' => $reccomanded_medical_test,
                'terms' => $terms,
                'reccomanded_medical_test_show' => $reccomanded_medical_test_show,
                'investigation_history_show' => $investigation_history_show,
                'rinvestigationDel_show' => $rinvestigationDel_show,
                'periods' => $periods
            ]);
        } catch (Exception $ex) {

            return back()->with('error', 'An unexpected error occurred. Please try again later.');
        }
    }

public function appointment_search(Request $request)
{
    $request->validate([
        'keyword' => 'required|string',
    ]);

    try {
        $currentDate = \Carbon\Carbon::today()->toDateString();
        $keyword = $request->keyword;

        $appointments = Appoinment::query()
            ->with('patient') // eager load the patient relationship
            ->where('status', '0')
            ->whereDate('date', $currentDate)
            ->whereHas('patient', function ($query) {
                $query->where('status', '0');
            })
            ->where(function ($query) use ($keyword) {
                $query->whereHas('patient', function ($q) use ($keyword) {
                    $q->where('nic', 'like', '%' . $keyword . '%')
                        ->orWhere('family_name', 'like', '%' . $keyword . '%')
                        ->orWhere('name', 'like', '%' . $keyword . '%')
                        ->orWhere('mobile', 'like', '%' . $keyword . '%')
                        ->orWhere('address', 'like', '%' . $keyword . '%');
                });
            })
            ->orderByDesc('date')
            ->get();

        if ($appointments->isEmpty()) {
            return redirect()->back()->with('error', 'No appointments found for the given keyword.');
        }

        // 🔥 Correct variable passed to match Blade expectation
        return view('newDoctorScreen', ['appoinments' => $appointments]);

    } catch (\Illuminate\Database\QueryException $e) {
        return redirect()->back()->with('error', 'Database error: ' . $e->getMessage());
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}


    public function homeview()
    {
        try {
            $currentDate = Carbon::today();
    
            // Count waiting list appointments
            $waitingList = Appoinment::where('status', '=', '0')
                ->whereDate('date', $currentDate)
                ->whereHas('patient', function ($query) {
                    $query->where('status', '=', '0');
                })
                ->count();
    
            // Count finished list appointments
            $finishedList = Appoinment::where('status', '=', '1')
                ->whereDate('date', $currentDate)
                ->whereHas('patient', function ($query) {
                    $query->where('status', '=', '0');
                })
                ->count();
    
            // Count active patients
            $patientList = Patients::where('status', '=', '0')->count();
    
            // Count active drugs
            $drugsList = Drugs::where('status', '=', '0')->count();
    
            return view('home', [
                'waiting_list' => $waitingList,
                'finished_list' => $finishedList,
                'patient_list' => $patientList,
                'drugs_list' => $drugsList
            ]);
        } catch (QueryException $ex) {
            return back()->with('error', 'Database error. Please try again later.');
        } catch (Exception $ex) {
            return back()->with('error', 'An unexpected error occurred. Please try again later.');
        }
    }
    public function updateProfilePicture(Request $request)
    {
        try {
            $request->validate([
                'profile_picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // 2048 kilobytes = 2 megabytes
            ]);
    
            $user = Auth::user();
    
            if ($request->hasFile('profile_picture')) {
                $profilePicture = $request->file('profile_picture');
    
                // Check if the file size exceeds the limit
                $maxFileSize = 2048 * 1024; // Convert to kilobytes
                if ($profilePicture->getSize() > $maxFileSize) {
                    throw ValidationException::withMessages(['profile_picture' => 'File size exceeds the limit.']);
                }
    
                // Delete existing profile picture
                if ($user->profile_picture) {
                    Storage::disk('public')->delete($user->profile_picture);
                }
    
                // Store new profile picture
                $profilePicturePath = $profilePicture->store('profile_pictures', 'public');
                $user->profile_picture = $profilePicturePath;
                $user->save();
            }
    
            return redirect()->route('profile')->with('success', 'Profile picture updated successfully.');
        } catch (ValidationException $ex) {
            return back()->with('error','An unexpected error occurred while updating profile picture.');
        } catch (\Throwable $ex) {
            return back()->with('error', 'An unexpected error occurred while updating profile picture.');
        }
    }
public function profile()
{
    return view('profile.index');
}
public function update(Request $request)
{
    try {
        $user = User::find($request->id);

        if (!$user) {
            throw new Exception("User with ID {$request->id} not found");
        }

        $user->update([
            'name' => $request->name,
            'age' => $request->age,
            'mid' => $request->mid,
            'nic' => $request->nic,
            'number' => $request->number,
        ]);

        // Retrieve appointments
        $currentDate = Carbon::today();
        $appointments = Appoinment::select('appointments.*', 'patients.name as patientname', 'patients.id as patientid')
            ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
            ->where('appointments.status', '=', '0')
            ->where('appointments.date', '=', $currentDate)
            ->where('patients.status', '=', '0')
            ->where('appointments.active', '=', '0')
            ->get();

        return view('newDoctorScreen', ['appointments' => $appointments])->with('success', 'Successfully Updated User !');
    } catch (QueryException $ex) {
        return back()->with('error', 'Database query error. Please try again later.');
    } catch (Exception $ex) {
        return back()->with('error', 'An unexpected error occurred. Please try again later.');
    }
}
public function printOPd($id)
{
    try {
        $currentDate = Carbon::today();

        // Calculate amounts
        $amount = InvestigationDetails::where('patient_id', $id)
            ->whereDate('channel_date', $currentDate)
            ->sum('amount');

        $doctorAmount = InvestigationDetails::where('patient_id', $id)
            ->whereDate('channel_date', $currentDate)
            ->sum('Doctoramount');

        $total = $amount + $doctorAmount;

        // Retrieve drug history
        $drugHistory = ReccomandedOpdDrug::select('drug', 'dose', 'period', 'terms')
            ->where('appointment_date', $currentDate)
            ->where('patient_id', $id)
            ->get();

        // Retrieve patient details
        $patient = Patients::find($id);

        if (!$patient) {
            throw new Exception("No matching record found for patient with ID $id");
        }

        // Retrieve appointment details
        $appointments = Appoinment::where('patient_id', $id)
            ->where('date', $currentDate)
            ->get();

        return view('opd_report', [
            'opdReport' => $drugHistory,
            'patients' => [$patient],
            'amount' => $amount,
            'appoi' => $appointments,
            'Doctoramount' => $doctorAmount,
            'total' => $total
        ]);
    } catch (QueryException $ex) {
        return back()->with('error', 'Database query error. Please try again later.');
    } catch (Exception $ex) {
        return back()->with('error',  'An unexpected error occurred. Please try again later.');
    }
}
    public function updateFingerprints(Request $request)
    {
        try{
        $newUserId = $request->input('newUserId');
        $oldUserId = $request->input('oldUserId');

        $newPatient = Patients::find($newUserId);

        if (!$newPatient) {
            return "No matching record found for user $newUserId";
        }

        $fingerprintData = $newPatient->fingerprint_id;

        $oldPatient = Patients::find($oldUserId);

        if (!$oldPatient) {
            return "No matching record found for user $oldUserId";
        }

        $fingers = ['finger2', 'finger3', 'finger4', 'finger5'];

        foreach ($fingers as $finger) {
            if ($oldPatient->$finger === null) {
                $oldPatient->$finger = $fingerprintData;
                $oldPatient->save();
            }
        }
        $newPatient->fingerprint_id = '';
        $newPatient->status = '1';
        $newPatient->save();

        Appoinment::where('patient_id', $newUserId)
    ->update(['patient_id' => $oldUserId]);

InvestigationDetails::where('patient_id', $newUserId)
    ->update(['patient_id' => $oldUserId]);

DB::table('reccomanded_outside_drugs')
    ->where('patient_id', $newUserId)
    ->update(['patient_id' => $oldUserId]);

DB::table('reccomanded_opd_drugs')
    ->where('patient_id', $newUserId)
    ->update(['patient_id' => $oldUserId]);

DB::table('investigation_histories')
    ->where('patient_id', $newUserId)
    ->update(['patient_id' => $oldUserId]);

DB::table('medical_test')
    ->where('patient_id', $newUserId)
    ->update(['patient_id' => $oldUserId]);

        // All columns are filled
        $currentDate = Carbon::today();

        $appoinments =  DB::table('appoinments')
        ->select('appoinments.*', DB::raw('patients.name as patientname'),DB::raw('patients.id as patientid'))
        ->leftjoin('patients','appoinments.patient_id','=','patients.id')
        ->where('appoinments.status' , '=', '0')
        ->where('appoinments.date' , '=', $currentDate)
         ->where('patients.status' , '=', '0')
             ->where('appoinments.active' , '=', '0')
        ->get();
        
        return view('newDoctorScreen', ['appoinments' => $appoinments]);
   
} catch (QueryException $ex) {
    return back()->with('error', 'Database query error. Please try again later.');
} catch (Exception $ex) {
    return back()->with('error',  'An unexpected error occurred. Please try again later.');
} }
public function reports()
{
    try {
        $currentDate = Carbon::today();
        $finishedList = Appoinment::select('appoinments.*', 'patients.name as patientname', 'investigation_details.Doctoramount')
            ->with('patient')
            ->leftJoin('patients', 'appoinments.patient_id', '=', 'patients.id')
            ->leftJoin('investigation_details', function ($join) {
                $join->on('appoinments.patient_id', '=', 'investigation_details.patient_id')
                    ->where('investigation_details.channel_date', '=', now()->toDateString());
            })
            ->where('appoinments.date', now()->toDateString())
            ->where('appoinments.status', '1')
            ->get();

        $monthlyReports = [];
        $yearlyReports = [];

        for ($i = 0; $i < 12; $i++) {
            $currentMonth = $currentDate->copy()->subMonths($i);
            $monthData = InvestigationDetails::whereMonth('channel_date', $currentMonth->month)
                ->whereYear('channel_date', $currentMonth->year)
                ->get();

            $monthlyReports[] = [
                'month' => $currentMonth->format('F Y'),
                'numberOfPatients' => $monthData->count(),
                'totalAmount' => $monthData->sum('amount'),
            ];

            $currentYear = $currentDate->copy()->subYears($i)->year;

            if ($currentYear > 2022) {
                $yearData = InvestigationDetails::whereYear('channel_date', $currentYear)
                    ->get();

                $yearlyReports[] = [
                    'year' => $currentYear,
                    'numberOfPatients' => $yearData->count(),
                    'totalAmount' => $yearData->sum('amount'),
                ];
            }
        }

        $groupedDetails = InvestigationHistory::groupBy('investtigation')
        ->selectRaw('investtigation, count(*) as patient_count')
        ->get();
    

        return view('reports', [
            'finishedList' => $finishedList,
            'monthlyReports' => $monthlyReports,
            'yearlyReports' => $yearlyReports,
            'groupedDetails' => $groupedDetails,
        ]);
    } catch (QueryException $ex) {
        return redirect()->back()->with('error', 'Database error..! ');
    } catch (Exception $ex) {
        return redirect()->back()->with('error',  'An unexpected error occurred. Please try again later.');
    }
}

    
    public function addMedicalTestnot(Request $request)
    {
        try {
            $medicalTestName = $request->input('medical_test_name');
    
            $medicalTest = new MedicalTest();
            $medicalTest->test_name = $medicalTestName;
    
            $medicalTest->save();
    
            return response()->json(['success' => true]);
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        } catch (\Exception $e) {
            return redirect()->back()->with('error',  'An unexpected error occurred. Please try again later.');
        }
    }
    public function addInvestiTestnot(Request $request)
    {
        try {
            $medicalTestName = $request->input('category_name');
    
            $diagnosticCategory = new DiagnosticCategory();
            $diagnosticCategory->category_name = $medicalTestName;
                $diagnosticCategory->save();
    
            return response()->json(['success' => true]);
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        } catch (\Exception $e) {
            return redirect()->back()->with('error',  'An unexpected error occurred. Please try again later.');
        }
    }
    public function addDrugnot(Request $request)
    {
        try {
            $drug_name = $request->input('drug_name');
                $drug = new Drugs();
            $drug->drug_name = $drug_name;
    
            $drug->save();
    
            return response()->json(['success' => true]);
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        } catch (\Exception $e) {
            return redirect()->back()->with('error',  'An unexpected error occurred. Please try again later.');
        }
    }
}
