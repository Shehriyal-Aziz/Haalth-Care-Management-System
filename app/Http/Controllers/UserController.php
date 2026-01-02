<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cities;
use App\Models\Branch;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;



class UserController extends Controller
{
    //

    public function home()
    {
        $cities = cities::get();
        $doctors = User::where('role', 'doctor')->get();
        $branches = Branch::get();

        return view('index', compact('cities', 'doctors', 'branches'));
    }
    public function getDoctorsByBranch(Request $request)
    {
        $branch_id = $request->input('branch_id');

        $doctors = User::where('branch_id', $branch_id)
            ->where('role', 'doctor')
            ->get();
        return response()->json($doctors);
    }
    public function requestForDoctor(Request $request)
    {
        $user = auth()->User();
        $user->role = 'Requested to become a doctor';
        $user->doctorstatus = 'pending';
        $user->phone = $request->input('phone');
        $user->specialization = $request->input('specialization');
        $user->experience = $request->input('experience');
        $user->city = $request->input('citylist');
        $user->branch_id = $request->input('branch_id'); // save branch
        $user->starttime = $request->input('starttime');
        $user->stoptime = $request->input('stoptime');

        if ($cv = $request->file('cv')) {
            $cvName = time() . '_' . $cv->getClientOriginalName();
            $cv->move(public_path('uploads/doctorcvs'), $cvName);
            $user->cv = $cvName;
        }

        $user->save();

        return redirect()->back()->with('success', 'Your request to become a doctor has been submitted successfully.');
    }
    public function getDoctorByCity(Request $req)
    {
        // When a city is selected, send me all doctors from that city so I can show them in a dropdown.
        $cityname = $req->input('cname');
        $usersofcity = User::where('city', $cityname)->where('role', 'doctor')->get();
        return response()->json($usersofcity);
    }
    // Store contact form submission
    public function storeContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Contact::create($request->all());

        return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }

    // Display contact records for admin
    public function showContacts()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.contact', compact('contacts'));
    }

    // Mark contact as read
    public function markAsRead($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->update(['is_read' => true]);

        return back()->with('success', 'Contact marked as read.');
    }

    // Delete contact
    public function deleteContact($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return back()->with('success', 'Contact deleted successfully.');
    }
    public function getAllDoctors()
    {
        $doctors = User::where('role', 'doctor')
            ->where('doctorstatus', 'accepted')
            ->select('id', 'name', 'email', 'phone', 'specialization', 'profile_photo_path')
            ->get();

        return response()->json($doctors);
    }
}
