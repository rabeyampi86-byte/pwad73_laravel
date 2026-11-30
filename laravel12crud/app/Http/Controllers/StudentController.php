<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$title = "Student List";
        $data['students'] = Student::all();
        $data['title'] = "Student List";
        //dd($data);
        return view('student.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // $request->validate([
    //     'name' => 'required',
    //     'email' => 'required|email',
    //     'gender' => 'required'
    // ]);

    $student = new Student();

    // $student->name = $request->name;
    // $student->email = $request->email;
    // $student->gender = $request->gender;
    $student->create([
        'name' => $request->name,
        'email' => $request->email,
        'gender' => $request->gender
    ]);

    //$student->save();

    return redirect('/students')->with('success', 'Student added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student, $id)
    {
        $data= $student->find($id);
        return view('student.edit', compact('data'));

        //return "I am here";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student, $id)
    {
        $std = $student->find($id);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender
        ];
        $std->update($data);
        return redirect('/students')->with('success', 'Update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student, $id)
    {
        $student = Student::find($id);
        $student->delete();
        return redirect('/students')->with('success', 'Delete successfully');
    }
}
