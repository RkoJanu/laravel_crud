<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;


class StaffController extends Controller
{
    public function index(){
        $staffs=Staff::get();
        return view('layouts.index',['staffs'=>$staffs]);
    }

    public function create(){
        return view('layouts.create');
    }

    public function store(Request $request){
       $request->validate([
            'staff_name' => 'required',
            'email' => 'required',
            'phone_number' => 'required',
            'address' => 'required',
        ]);

        // Store the validated data in the database
      Staff::create([
            'staff_name' => $request->staff_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);

        return redirect('/')->with('success', 'Staff member created successfully.');
    }
    public function edit($id){
        $staff=Staff::find($id);
        return view('layouts.edit',['staff'=>$staff]);
    }

    public function update(Request $request,$id){
        $request->validate([
            'staff_name' => 'required',
            'email' => 'required',
            'phone_number' => 'required',
            'address' => 'required',
        ]);

        // Store the validated data in the database
       Staff::where('id',$id)->update([
            'staff_name' => $request->staff_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);
        return redirect('/')->with('success', 'Staff member updated successfully.');

    }
    public function destroy($id){
        Staff::where('id',$id)->delete();
        return redirect('/')->with('success', 'Staff member deleted successfully.');
    }

}
