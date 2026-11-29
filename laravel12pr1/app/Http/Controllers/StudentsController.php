<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function index(){
        return view('students');
        //echo "Hello";
    }
    public function create(){
        return view('addstudent');
        //echo "Hello";
    }
}
