<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;
class FrontendController extends Controller
{
    public function home()
    {
        $data['students'] = Student::all();
        $data['title'] = "Home page";
        $data['msg'] = "Today's cake was too good";
        $data['cakes'] = ['Vhapa Petha', 'Pati Shapta', 'Mera Petha', 'Citoyi Petha', 'Puli Petha'];
        return Inertia::render('Home',$data);
    }
    /**
     * Display a listing of the resource.
     */
    public function about()
    {
        return Inertia::render('About');
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
