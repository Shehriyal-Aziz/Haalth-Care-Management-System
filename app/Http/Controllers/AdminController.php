<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\cities;
use App\Models\Branch;
use App\Models\Department;

class AdminController extends Controller
{
    //
 public function getCities()
{
    $cities = cities::orderBy('created_at', 'desc')->get();
    return view('Admin.cities', compact('cities'));
}


public function addcity(Request $request)
{
    // Validate the input
    $request->validate([
        'cityname' => 'required|string|max:255|unique:cities,cityname'
    ], [
        'cityname.required' => 'City name is required',
        'cityname.unique' => 'This city already exists'
    ]);

    // Create new city
    $city = new cities();
    $city->cityname = $request->cityname;
    $city->save();

    return redirect()->route('admin.cities')->with('success', 'City "' . $request->cityname . '" has been added successfully!');
}



 
public function deleteCity($id)
{
    $city = cities::findOrFail($id);
    $cityName = $city->cityname;
    $city->delete();
    
    return redirect()->back()->with('success', 'City "' . $cityName . '" has been deleted successfully!');
}






    public function getdoctors()
    {
        $doctors = User::where('role', 'Requested to become a doctor')->get();
        return view('Admin.doctors', compact('doctors'));
    }
  public function Doctor_Request_Accept($doctor)
  {
     $doc = User::find($doctor);
     $doc->doctorstatus = 'accepted';
        $doc->role = 'doctor';
        $doc->save();

     return redirect()->back()->with('success', 'Doctor request accepted successfully.');
  }
  public function Doctor_Request_Reject($doctor)
  {
     $doc = User::find($doctor);
     $doc->doctorstatus = 'rejected';
        $doc->role = 'user';
        $doc->save();

     return redirect()->back()->with('success', 'Doctor request rejected successfully.');
  }
 




public function getBranches()
{
    $branches = Branch::latest()->get();
     $cities = cities::get();
    return view('Admin.branches', compact('branches','cities'));
}

public function getDepartments()
{
    $departments = Department::orderBy('created_at', 'desc')->get();
    return view('Admin.department', compact('departments'));
}


public function addDepartment(Request $request)
{
    // Validate the input
    $request->validate([
        'name' => 'required|string|max:255'
    ], [
        'name.required' => 'Department name is required',
        
    ]);

    // Create new Department
    $departments = new Department();
    $departments->name = $request->name;
    $departments->save();

    return redirect()->route('admin.department')->with('success', 'Department "' . $request->name . '" has been added successfully!');
}



 
public function deleteDepartment($id)
{
    $departments = Department::findOrFail($id);
    $DepartmentName = $departments->name;
    $departments->delete();
    
    return redirect()->back()->with('success', 'Departments "' . $DepartmentName . '" has been deleted successfully!');
}
}
