<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        return view('students.create',compact('students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1️⃣ Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'course' => 'required|string|max:255',
        'enrollment_date' => 'required|date',
    ]);

    // 2️⃣ Save to database
    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
        'enrollment_date' => $request->enrollment_date,
    ]);

    // 3️⃣ Redirect to index page with success message
    return redirect()->route('students.index')->with('success', 'Student added successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student')) ->with('success','Student created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'course' => 'required',
            'enrollment_date' => 'required',
        ]);
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success','Student updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::all()->find($id);
        $student->delete();
        return redirect()->route('students.index')->with('success','Student deleted successfully');
    }
}
