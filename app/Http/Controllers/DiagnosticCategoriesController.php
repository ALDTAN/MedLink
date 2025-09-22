<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DiagnosticCategory;
use Illuminate\Database\QueryException; 

class DiagnosticCategoriesController extends Controller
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

        return view('diagnosticCategoriesAddView');

    }

    public function add(Request $request)
    {                try {

		$data=[
                    'category_name' => $request->category_name
                ];
                DiagnosticCategory::create($data);
                

                    return redirect()->back()->with('success', 'Successfully Added Diagnostic Categorie!');

                } catch (\Exception $e) {

                    return redirect()->back()->with('error', 'Diagnostic Categorie Inserting Error ..!');
                }
                catch (QueryException $e) {
                    return redirect()->back()->with('error', 'Database error! ');
                }
}
public function diagnosticCategories_list()
{
    try {
        // Paginated active diagnostic categories
        $diagnosticcategories_list = DiagnosticCategory::where('status', 0)
            ->orderBy('category_name', 'asc')
            ->paginate(10, ['*'], 'active_page'); // 10 per page

        // Paginated deleted diagnostic categories
        $diagnosticcategories_deleted_list = DiagnosticCategory::where('status', 1)
            ->orderBy('category_name', 'asc')
            ->paginate(10, ['*'], 'deleted_page'); // 10 per page

        return view('diagnosticCategoriesListView', [
            'diagnosticcategories_list' => $diagnosticcategories_list,
            'diagnosticcategories_deleted_list' => $diagnosticcategories_deleted_list
        ]);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Diagnostic Category Inserting Error ..!');
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
}

public function delete(Request $request)
{
    try {
        // Find the diagnostic category by its ID
        $diagnosticCategory = DiagnosticCategory::findOrFail($request->id);
        
        // Set the status to '1' to mark it as deleted
        $diagnosticCategory->status = '1';
        
        // Save the changes to the database
        $diagnosticCategory->save();
        
        // Redirect to the diagnostic categories list view with success message
        return redirect()->route('diagnosticCategories_view')
            ->with('success', 'Successfully Deleted Diagnostic Category!');
    } catch (\Exception $e) {
        // Redirect back with error message if an exception occurs
        return redirect()->back()->with('error', 'Diagnostic Category Deleted Error..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..!' );
    }
}

public function active(Request $request){
    try {
    $diagnosticCategory =diagnosticCategory::find($request->id);
    $diagnosticCategory->status='0';
    
    
  
        $diagnosticCategory->save();
        return redirect()->route('diagnosticCategories_view')
            ->with('success', 'Successfully Actived diagnostic Category !');
    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'diagnosticCategory Active Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
}
public function diagnostic_categorie_search(Request $request)
{
    try {
        // Validate the request data
        $validatedData = $request->validate([
            'cat_name' => 'required',
        ]);

        $cat_name = $request->cat_name;

        // Query for active categories with search filter
        $diagnosticcategories_list = DiagnosticCategory::where('status', 0)
            ->where('category_name', 'LIKE', '%' . $cat_name . '%')
            ->orderBy('category_name', 'asc')
            ->paginate(10, ['*'], 'active_page')
            ->appends(['cat_name' => $cat_name]); // preserve search input

        // Query for deleted categories
        $diagnosticcategories_deleted_list = DiagnosticCategory::where('status', 1)
            ->orderBy('category_name', 'asc')
            ->paginate(10, ['*'], 'deleted_page')
            ->appends(['cat_name' => $cat_name]);

        return view('diagnosticCategoriesListView', [
            'diagnosticcategories_list' => $diagnosticcategories_list,
            'diagnosticcategories_deleted_list' => $diagnosticcategories_deleted_list
        ]);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    } catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
}

    
    public function edit($id)
    {

        try {
            // Retrieve the diagnostic category by its ID
            $diagnostic_category = DiagnosticCategory::findOrFail($id);
            
            // Return the view with the retrieved diagnostic category
            return view('diagnosticCategoriesEditView', ['diagnostic_categories' => [$diagnostic_category]]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error..! ');
        }
    }

    public function update(Request $request)

    {
        try {
        $diagnostic_categories = diagnosticCategory::find($request->id);
        $diagnostic_categories->update([
        'category_name' => $request->category_name,
        
    ]);
   
        return redirect()->back()->with('success', ' Successfully Updated diagnostic Category !');
        

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Diagnostic Category Updated Error ..!');
    }
    catch (QueryException $e) {
        return redirect()->back()->with('error', 'Database error..! ');
    }
}
}
