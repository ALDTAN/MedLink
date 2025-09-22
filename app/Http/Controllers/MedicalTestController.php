<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MedicalTest;
use Illuminate\Database\QueryException; // Import the QueryException class

class MedicalTestController extends Controller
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
        return view('medicalTestAdd');

    }


    public function add(Request $request)
    {
        $request->validate([
            'test_name' => 'required|string|max:255'
        ]);

        try {
            MedicalTest::create([
                'test_name' => $request->test_name
            ]);

            return redirect()->back()->with('success', 'Successfully added medical test!');
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Error adding medical test..! ');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..! ' );
        }
    }

public function medical_test_list()
{
    try {
        // Paginated active medical tests
        $medical_test_list = MedicalTest::where('status', 0)
            ->orderBy('test_name', 'asc')
            ->paginate(10, ['*'], 'active_page');

        // Paginated deleted medical tests
        $medical_test_list_deleted = MedicalTest::where('status', 1)
            ->orderBy('test_name', 'asc')
            ->paginate(10, ['*'], 'deleted_page');

        return view('medicalTestList', [
            'medical_test_list' => $medical_test_list,
            'medical_test_list_deleted' => $medical_test_list_deleted
        ]);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error...! ');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error...! ');
    }
}

    public function delete(Request $request){
        $medical_test = MedicalTest::find($request->id);
        $medical_test->status='1';
        

        try {
            $medical_test->save();
            return redirect()->route('medical_test_view')
            ->with('success', 'Successfully Deleted Medical Test !');
        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'medical_test Deleted Error ..!');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..!');
        }
    }

    public function active(Request $request){
        $medical_test = MedicalTest::find($request->id);
        $medical_test->status='0';
        

        try {
            $medical_test->save();
            return redirect()->route('medical_test_view')
            ->with('success', 'Successfully Actived Medical Test !');
        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'medical_test Active Error ..!');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
    }


    public function medical_test_search(Request $request)
{
    try {
        // Start query for active medical tests
        $medical_test_list = MedicalTest::query();

        if ($request->filled('test_name')) {
            $test_name = $request->input('test_name');
            $medical_test_list->where('test_name', 'LIKE', '%' . $test_name . '%');
        }

        // Apply filter for active tests, order, and paginate
        $medical_test_list = $medical_test_list->where('status', 0)
            ->orderBy('test_name', 'asc')
            ->paginate(10, ['*'], 'active_page')
            ->appends(['test_name' => $request->input('test_name')]); // retain search input

        // Query and paginate deleted tests
        $medical_test_list_deleted = MedicalTest::where('status', 1)
            ->orderBy('test_name', 'asc')
            ->paginate(10, ['*'], 'deleted_page')
            ->appends(['test_name' => $request->input('test_name')]);

        return view('medicalTestList', [
            'medical_test_list' => $medical_test_list,
            'medical_test_list_deleted' => $medical_test_list_deleted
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
            $medical_test = MedicalTest::findOrFail($id);
            return view('medicalTestEdit', ['medical_tests' => [$medical_test]]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error...! ');

        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'test_name' => 'required|string|max:255'
        ]);

        try {
            $medicalTest = MedicalTest::find($request->id);
            $medicalTest->update([
                'test_name' => $request->test_name,
            ]);

            return redirect()->back()->with('success', 'Successfully updated medical test!');
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Error updating medical test...! ');
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error...! ');
        }
    }

}
