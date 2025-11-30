<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CollegeStudent; 

class CollegeStudentController extends Controller
{
    public function showForm() {
        $students = CollegeStudent::all();
        return view('add_student', compact('students'));
    }

    public function add(Request $request) {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'hall_ticket_no' => 'required',
            'department' => 'required',
            'college' => 'required',
            'graduation' => 'required',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
        ]);

        CollegeStudent::create($request->all());

        return redirect('/add')->with('success', 'Student registered successfully!');
        
    }
}
