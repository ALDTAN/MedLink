<?php

namespace App\Http\Controllers;

use App\Models\Appoinment;
use App\Models\InvestigationHistory;
use App\Models\MedicalTest;
use App\Models\RecommendedMedicalTest;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\InvestigationDetails;
use App\Models\Patients;
use PDF;
use Carbon\Carbon;
use Illuminate\Database\QueryException; // Import the QueryException class

class PatientController extends Controller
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
        try {
            $titles = Title::all();
            $patients = Patients::all(); 
    
            $familyNames = $patients->groupBy('family_name')->map(function ($group) {
                return $group->first()->family_name;
            });
    
            return view('patientAdd', ['titles' => $titles, 'familyNames' => $familyNames]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error...! ');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..! ');
        }
    }
    
    
public function add(Request $request)
{
    try {

    if ($request->birthday != null) {
        $birthday = $request->birthday . '-01'; 
    } else {
        $birthday = null; 
    }

    $data = [
        'title' => $request->title,
        'family_name' => $request->family_name,
        'name' => $request->name,
        'birthday' => $birthday,
        'age' => $request->age,
        'gender' => $request->gender,
        'address' => $request->address,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'height_feets' => $request->height_feets,
        'height_inches' => $request->height_inches,
        'height_cen' => $request->height_cen,
        'weight' => $request->weight,
        'nic' => $request->nic,
        'occupation' => $request->occupation,
        'allergies' => $request->allergies,
    ];

    Patients::create($data);

    $lastPID = Patients::latest('id')->value('id');


   
           return redirect()->route('appointment.add', ['id' => $lastPID])
                         ->with('success', 'Successfully Added Patient!');
        } catch (\Exception $e) {

            return redirect()->back()->with('error','Error...!');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..! ');
        }
}


 public function patient_list_search_by_family_name(Request $request){
  
 try {
    $patientQuery = Patients::query()
        ->where('status', 0)
        ->with('title');

    if ($request->filled('family_name')) {
        $patientQuery->where('family_name', $request->family_name);
    }

    $patient_list = $patientQuery->get();

    return view('patisentpopup', ['patient_list' => $patient_list, 'currentPatientId' => $request->currentPatientId]);
} catch (\Exception $e) {
    return redirect()->back()->with('error', 'Error...!');
}
catch (QueryException $e) {
    return redirect()->back()->with('error', 'Database error...! ');
}
}
public function genReport(Request $request)
    {

        try {
            $request->validate([
                'id' => 'required',
                'selectedRows' => 'required',
                'pageName'=>'required'
            ], [
                'id.required' => 'This Patient is not found',
                'selectedRows.required' => ' List is required.',
                'pageName.required' => 'Something Went Wrong.'
            ]);
    
            $id = $request->input('id');
            $selectedValues = $request->input('selectedRows');
            $pageName = $request->input('pageName');
    
            $id = $request->input('id');
            $patient = Patients::with('title:id,title')->findOrFail($id);
    
            // Load the view with data
            return view('test',['selectedValues' => $selectedValues,'patients' => [$patient],'pageName' => $pageName]);
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Patient not found.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred.');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..! ');
        }
    }
    public function genmedReport(Request $request){
         // Retrieve the submitted data
         try {
            $request->validate([
                'id' => 'required',
                'selectedRows' => 'required',
                'pageName'=>'required'
            ], [
                'id.required' => 'This Patient is not found',
                'selectedRows.required' => 'Medical List is required.',
                'pageName.required' => 'Something Went Wrong.'
            ]);
    
            $id = $request->input('id');
            $selectedValues = $request->input('selectedRows');
            $pageName = $request->input('pageName');
    
            $id = $request->input('id');
            $patient = Patients::with('title:id,title')->findOrFail($id);
    
            // Load the view with data
            return view('test3',['selectedValues' => $selectedValues,'patients' => [$patient],'pageName' => $pageName]);
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Patient not found.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred.');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ' );
        }
    }



    // CREATE DRUG REPORT
    public function drugReport(Request $request) {
        try {
            $request->validate([
                'id' => 'required',
                'selectedRows' => 'required',
                'pageName'=>'required'
            ], [
                'id.required' => 'This Patient is not found',
                'selectedRows.required' => 'Drug List is required.',
                'pageName.required' => 'Something Went Wrong.'
            ]);
    
            $id = $request->input('id');
            $selectedRows = $request->input('selectedRows');
            $pageName = $request->input('pageName');
    
            $id = $request->input('id');
            $patient = Patients::with('title:id,title')->findOrFail($id);
    
            // Load the view with data
            return view('drugreport',['selectedRows' => $selectedRows,'patients' => [$patient],'pageName' => $pageName]);
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Patient not found.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred.');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ' );
        }
    }
    
    
    //PATIENT LIST PAGE IN PATIENT MANAGEMENT
public function patient_list_view()
    {
        try {
        $current = Carbon::today();

        $famname = Patients::select('family_name')
        ->groupBy('family_name')
        ->get();
        $appointmentList = Appoinment::where('date', $current)
                                      ->where('active', '0')
                                      ->get();

                                     $patientList = Patients::join('titles', 'titles.id', '=', 'patients.title')
    ->where('patients.status', '0')
    ->select('patients.*', 'titles.title as title')
    ->paginate(10);
        return view('patientListView',['famname' => $famname,'patient_list' => $patientList,'appoinment_list' => $appointmentList]);
    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Patient Updated Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    }
    }
  // PATIENT SERSRCH BAR   
 public function patient_list_search(Request $request)
    {
        try {
        $current = Carbon::today();
        $appointmentList = Appoinment::where('date', $current)
                                      ->where('active', '0')
                                      ->get();
                                      $famname = Patients::select('family_name')
                                      ->groupBy('family_name')
                                      ->get();
    
                                      $patientQuery = Patients::join('titles', 'titles.id', '=', 'patients.title');

                                      if (isset($request->keyword)) {
                                          $keyword = $request->keyword;
                                          $patientQuery->where(function($query) use ($keyword) {
                                              $query->where("patients.nic", 'LIKE', '%' . $keyword . '%')
                                                  ->orWhere("patients.family_name", 'LIKE', '%' . $keyword . '%')
                                                  ->orWhere("patients.name", 'LIKE', '%' . $keyword . '%')
                                                  ->orWhere("patients.mobile", 'LIKE', '%' . $keyword . '%');
                                          });
                                      }
                                      
                                     $patientList = $patientQuery->where("patients.status", "=", "0")
                                          ->select('patients.*', 'titles.title as title')
                                              ->paginate(10);

        return view('patientListView',['famname' => $famname , 'patient_list' => $patientList,'appoinment_list' => $appointmentList]);
    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Patient Seatch Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
    }


//EDIT PATIENT DETAILS IN PATIENT MANAGE
    public function edit_view($id)
    {
        try {
        $titles = Title::all(); 
        $famname = Patients::select('family_name')
        ->groupBy('family_name')
        ->get();
        $patient = Patients::find($id);    
        return view('patientEditView', ['titles' => $titles, 'patients' => [$patient], 'famname' => $famname]);
    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Patient Updated Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ' );
    }
    }


    //UPDATE PATIENT DETAILS IN PATIENT MANAGE EDIT PAGE
    public function update(Request $request)

    {
        try {
    if ($request->birthday != null) {
        $birthday = $request->birthday . '-01'; 
    } else {
        $birthday = null; 
    }
        $Patients = Patients::find($request->id);
    $Patients->update([
        'title' => $request->title,
        'family_name' => $request->family_name,
        'name' => $request->name,
        'birthday' => $birthday,
        'age' => $request->age,
        'gender' => $request->gender,
        'address' => $request->address,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'height_feets' => $request->height_feets,
        'height_inches' => $request->height_inches,
        'height_cen' => $request->height_cen,
        'weight' => $request->weight,
        'nic' => $request->nic,
                        'pmh' => $request->pmh,
        'occupation' => $request->occupation,
                'allergies' => $request->allergies,

    ]);
    

        return redirect()->back()->with('success', 'Successfully Updated Patient !');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Patient Updated Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    }
}


// PATEINT DELETE PATIENT MANAGE PAGE
public function delete(Request $request){
    $Patients = Patients::find($request->id);
    $Patients->status='1';
    
    try {
        $Patients->save();
        // return redirect()->back()->with('success', ' Successfully Deleted Patient !');
         return redirect()->route('patient_list.view')->with('success', ' Successfully Deleted Patient !');

    } catch (Exception $e) {

        return redirect()->back()->with('error', 'Patient Deleted Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
}

    // Medical Test HISTORY BUTTON IN DOCTOR SCREEN

public function medicalhistory($id)
{
    try {
        $patient = Patients::find($id);

        $medicaltest = RecommendedMedicalTest::where('patient_id', $id)
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('medicalHistory', [
            'medical_history' => $medicaltest,
            'patients' => [$patient]
        ]);
    } catch (\Exception $e) {
        return back()->withError('An error occurred..!');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...!');
    }
}

    
public function investigationhistory($id)
{
    try {
        // Get investigation history paginated and ordered by appointment date (newest first)
        $investigation_history = InvestigationHistory::where('patient_id', $id)
            ->orderBy('appointment_date', 'desc')
             ->paginate(10);

        // Find the patient
        $patient = Patients::find($id);

        // Get investigation details ordered by channel date (newest first)
        $investigationDetails = InvestigationDetails::where('patient_id', $id)
            ->orderBy('channel_date', 'desc')
             ->paginate(10);

        return view('investigationHistory', [
            'investigation_history' => $investigation_history,
            'patients' => [$patient],
            'investigation_details' => $investigationDetails
        ]);
    } catch (\Exception $e) {
        return back()->withError('An error occurred...!');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...!');
    }
}



    //PATIENT PROFILE BUTTON IN DOCTOR SCREEN
public function investigation_history($id)
    {
        try {
        $patient = Patients::find($id);    
      return view('investigation_history',['patients' => [$patient]]);
    } catch (\Exception $e) {
        return back()->withError('An error occurred....! ');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error....! ');
    }
    }


    //MEDICAL CERTIFICATE OPTION 2
    public function medical_certificate($id,$address1,$address2,$address3,$treatmentrep,$amountrep,$date1,$date2)
    {
        try {
        $date1 = Carbon::parse($date1);
        $date2 = Carbon::parse($date2);

$numberOfDays = $date1->diffInDays($date2);
$formatteddate1 = $date1->format('Y-m-d');
    $formatteddate2 = $date2->format('Y-m-d');
    $patient = Patients::find($id);

        $pdf= Pdf::loadView('medical2',['patients' =>[$patient],'address1' =>$address1,'address2'=>$address2,'address3'=>$address3,'treatmentrep'=>$treatmentrep,'amountrep'=>$amountrep,'date1'=>$formatteddate1,'date2'=>$formatteddate2,'numberOfDays'=>$numberOfDays]);
        return $pdf-> stream();
    } catch (\Exception $e) {
        return back()->withError('An error occurred...! ');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    }
   }

       //MEDICAL CERTIFICATE OPTION 1
   public function medical_certificate2($id,$address1,$address2,$address3,$treatmentrep,$amountrep,$date1,$date2)
   {
    try {
    $date1 = Carbon::parse($date1);
    $date2 = Carbon::parse($date2);
    $numberOfDays = $date1->diffInDays($date2);

    $formatteddate1 = $date1->format('Y-m-d');
    $formatteddate2 = $date2->format('Y-m-d');
    $patient = Patients::find($id);

       $pdf = Pdf::loadView('medical', ['patients' =>[$patient],'address1' =>$address1,'address2'=>$address2,'address3'=>$address3,'treatmentrep'=>$treatmentrep,'amountrep'=>$amountrep,'date1'=>$formatteddate1,'date2'=>$formatteddate2,'numberOfDays'=>$numberOfDays]);
           $pdf->setPaper('a5');

       return $pdf->stream();
    } catch (\Exception $e) {
        return back()->withError('An error occurred...! ' );
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error....! ');
    }
   }



   // PRINT MEDICAL TESTS FUNCTION
   public function medical_test_report(Request $request)
    {
        try {
            $request->validate([
                'uid' => 'required',
                'tableMedical' => 'required'
            ], [
                'uid.required' => 'This Patient is not found',
                'tableMedical.required' => 'The OPD Drug List is required.'
            ]);
            $tableMedical = json_decode($request->input('tableMedical'), true);

            $id = $request->input('uid');


            $patient = Patients::select('patients.*', 'titles.id as title')
                ->leftJoin('titles', 'patients.title', '=', 'titles.id')
                ->where('patients.id', $id)
                ->get()
                ->first();
        
            if (!$patient) {
                return back()->with('error', 'Patient not found.');
            }
        
            return view('medical_test_report',['tableMedical' => $tableMedical,'patients' =>[$patient]]);
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
         catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->withError('An error occurred...! ');
        }

   }



   //OPD SIDE DRUG PRINT FUNCTION
   public function opd_report(Request $request)
   {
       try {
           $request->validate([
               'uid' => 'required',
               'tableData' => 'required'
           ], [
               'uid.required' => 'This Patient is not found',
               'tableData.required' => 'The OPD Drug List is required.'
           ]);
           
           $id = $request->input('uid');
           $currentDate = Carbon::today();

           $appointments = Appoinment::where('patient_id', $id)
               ->whereDate('date', $currentDate)
               ->get();
       
           $tableData = json_decode($request->input('tableData'), true);
           $amount = json_decode($request->input('amount'), true);
           $Doctoramount = json_decode($request->input('Doctoramount'), true);
           $total = $amount + $Doctoramount;
       
           $patient = Patients::select('patients.*', 'titles.id as title')
               ->leftJoin('titles', 'patients.title', '=', 'titles.id')
               ->where('patients.id', $id)
               ->get()
               ->first();
       
           if (!$patient) {
               return back()->with('error', 'Patient not found.');
           }
           return view('opd_report', [
               'opdReport1' => $tableData,
               'patients' => [$patient],
               'amount' => $amount,
               'appoi' => $appointments,
               'total' => $total,
               'Doctoramount' => $Doctoramount
           ]);
       }
       catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    } catch (\Illuminate\Validation\ValidationException $e) {
           return back()->withErrors($e->validator)->withInput();
       } catch (\Exception $e) {
           return back()->withError('An error occurred...! ');
       }
   }
   

//OUT SIDE DRUG REPORT PRINT FUNCTION
public function out_report(Request $request)
{
    try {
        $tableoutData = json_decode($request->input('tableOutData'), true);
        $id = $request->input('uid');
        
        $patient = Patients::select('patients.*', 'titles.id as title')
            ->leftJoin('titles', 'patients.title', '=', 'titles.id')
            ->where('patients.id', $id)
            ->first();

        if (!$patient) {
            return back()->with('error', 'Patient not found.');
        }

        return view('out_report', ['outReport' => $tableoutData, 'patients' => [$patient]]);
    }  catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error....! ');
    }
    catch (\Exception $e) {
        return back()->withError('An error occurred...! ');
    }
}


//PRINT BARCODE ID 
 public function barcode($id)
 {
     $patient = Patients::find($id);
 
     if (!$patient) {
        return redirect()->back()->with('error', 'Patient not found.');
        }
     return view('barcode', ['patients' => [$patient]]);
 }
 
}


 



