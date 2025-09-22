<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Drugs;
use App\Models\reccomandedOpdDrug;
use App\Models\reccomandedOutsideDrugs;
use App\Models\Patients;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException; // Import the QueryException class
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DrugsController extends Controller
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
        return view('drugsAdd');

    }

    public function add(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'drug_name' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with('error', 'something error');
            }

            $drugName = $request->input('drug_name');

            $drugId = Drugs::where('drug_name', $drugName)->count();

            if ($drugId > 0) {
                return redirect()->back()->with('error', 'This Drug Name already available');
            }

            $data = [
                'drug_name' => strtoupper($drugName),
            ];

            Drugs::create($data);

            return redirect()->back()->with('success', 'Successfully Added Drug !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error..! ');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..! ' );
        }
    }
public function drugs_list()
{
    try {
        // Active drugs (status = 0) with pagination
        $drugs_list = Drugs::where('status', '0')
                            ->orderBy('drug_name')
                            ->paginate(10, ['*'], 'active_page'); // 10 items per page

        // Deleted drugs (status = 1) with pagination
        $drugs_list_deleted = Drugs::where('status', '1')
                                    ->orderBy('drug_name')
                                    ->paginate(10, ['*'], 'deleted_page'); // 10 items per page

        return view('drugsList', [
            'drugs_list' => $drugs_list,
            'drugs_list_deleted' => $drugs_list_deleted
        ]);

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error..! ');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    }
}

    public function delete(Request $request)
    {

        try {
            $drug = Drugs::find($request->id);
            $drug->status = '1';

            $drug->save();

            return redirect()->route('drugs_view')
            ->with('success', 'Successfully Deleted Drug !');
        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'Error..! ');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
    }
    public function active(Request $request)
    {

        try {
            $drug = Drugs::find($request->id);
            $drug->status = '0';

            $drug->save();
            return redirect()->route('drugs_view')
            ->with('success', 'Successfully Actived drug..!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error...! ');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
    }

    public function drug_search(Request $request)
{
    try {
        $drugs_list_query = Drugs::query();

        if ($request->has('drug_name') && !empty($request->input('drug_name'))) {
            $drug_name = $request->input('drug_name');
            $drugs_list_query->where('drug_name', 'LIKE', '%' . $drug_name . '%');
        }

        $drugs_list_query->where('status', 0)
                         ->orderBy('drug_name', 'asc');

        // Paginate active drugs
        $drugs_list = $drugs_list_query->paginate(10, ['*'], 'active_page');

        // Paginate deleted drugs
        $drugs_list_deleted = Drugs::where('status', 1)
                                   ->orderBy('drug_name', 'asc')
                                   ->paginate(10, ['*'], 'deleted_page');

        return view('drugsList', [
            'drugs_list' => $drugs_list,
            'drugs_list_deleted' => $drugs_list_deleted
        ]);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error...! ');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    }
}


    public function edit($id)
    {

        try {

            $drugs =  Drugs::all()->where('id', '=', $id);
            return view('drugsEdit', ['drugs' => $drugs]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error...! ');

        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
    }

    public function update(Request $request)

    {

        $drugs = Drugs::find($request->id);
        $drugs->update([
        'drug_name' => $request->drug_name,
    ]);
    
    try {
        return redirect()->back()->with('success', 'Successfully Updated Drug !');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Error....! ');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
    }
    
//     public function drughistory($id)
//     {
//                 try {

// // Fetch drug history for OPD drugs
// $drug_history = reccomandedOpdDrug::where('patient_id', '=', $id)
//     ->orderBy('appointment_date', 'desc')
//     ->get(['drug', 'dose', 'period', 'appointment_date']);

// // Fetch drug history for outside drugs
// $drug_out = reccomandedOutsideDrugs::where('patient_id', '=', $id)
//     ->orderBy('appointment_date', 'desc')
//     ->get(['drug', 'dose', 'period', 'appointment_date']);

// // Combine both collections
// $all_drugs = $drug_history->concat($drug_out);

// // Sort all drugs by appointment_date in descending order
// $sorted_drugs = $all_drugs->sortByDesc('appointment_date');
            
//             $patients =  Patients::all()->where('id', '=', $id);
            
//             return view('drug_history', ['drug_history' => $sorted_drugs, 'patients' => $patients]);
//         } catch (\Exception $e) {
//             return redirect()->back()->with('error', 'Error...! ');

//         }
//         catch (QueryException $e) {
//             return redirect()->back()->with('error', 'Database error...! ');

//         }
//     }

public function drughistory($id)
{
    try {
        // Fetch both datasets
        $drug_history = reccomandedOpdDrug::where('patient_id', $id)
            ->orderBy('appointment_date', 'desc')
            ->get(['drug', 'dose', 'period', 'appointment_date']);

        $drug_out = reccomandedOutsideDrugs::where('patient_id', $id)
            ->orderBy('appointment_date', 'desc')
            ->get(['drug', 'dose', 'period', 'appointment_date']);

        // Combine and sort
        $all_drugs = $drug_history->concat($drug_out);
        $sorted_drugs = $all_drugs->sortByDesc('appointment_date')->values(); // Ensure zero-based index

        // Manual pagination
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $sorted_drugs->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginated = new LengthAwarePaginator(
            $currentItems,
            $sorted_drugs->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $patients = Patients::where('id', $id)->get();

        return view('drug_history', [
            'drug_history' => $paginated,
            'patients' => $patients
        ]);

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error...!');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...!');
    }
}
public function drughistories($id)
{
    try {
        $filterName = request('filter_name');
        $filterDate = request('filter_date');

        // Query 1: Build the query for OPD Drugs (without ->get())
        $opdDrugsQuery = reccomandedOpdDrug::where('patient_id', $id)
            ->select('drug', 'dose', 'period', 'appointment_date')
            ->when($filterName, function ($query, $name) {
                return $query->where('drug', 'like', '%' . $name . '%');
            })
            ->when($filterDate, function ($query, $date) {
                return $query->whereDate('appointment_date', $date);
            });

        // Query 2: Build the query for Outside Drugs and UNION it with the first query
        // The final result will be a single query object
        $allDrugsQuery = reccomandedOutsideDrugs::where('patient_id', $id)
            ->select('drug', 'dose', 'period', 'appointment_date')
            ->when($filterName, function ($query, $name) {
                return $query->where('drug', 'like', '%' . $name . '%');
            })
            ->when($filterDate, function ($query, $date) {
                return $query->whereDate('appointment_date', $date);
            })
            ->union($opdDrugsQuery); // This merges the two queries at the database level

        // Now, order and paginate the final combined query
        // This is much cleaner and more efficient than manual pagination
        $paginatedDrugs = $allDrugsQuery->orderBy('appointment_date', 'desc')
            ->paginate(10)
            ->appends(request()->query()); // Ensures pagination links keep the filter values

        $patients = Patients::where('id', $id)->get();

        return view('drug_history', [
            'drug_history' => $paginatedDrugs, // Pass the new paginated object
            'patients' => $patients,
            'filter_name' => $filterName,
            'filter_date' => $filterDate
        ]);

    } catch (\Exception $e) {
        // For better debugging, you can log the actual error
        // \Log::error($e); 
        return redirect()->back()->with('error', 'An error occurred while fetching drug history.');
    } catch (QueryException $e) {
        // \Log::error($e);
        return redirect()->back()->with('error', 'A database error occurred.');
    }
}

}



