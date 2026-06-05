<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
   public function index()
{
    // Obtenemos todos los doctores de la base de datos
    $doctors = Doctor::all(); 
    
    // Pasamos $doctors a la vista
    return view('doctors.index', compact('doctors'));
}

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        Doctor::create($request->all());
        return redirect()->route('doctors.index');
    }

    public function edit($id)
{
    // Buscas al doctor en la base de datos
    $doctor = Doctor::findOrFail($id);
    
    // Envías la variable 'doctor' a la vista
    return view('doctors.edit', compact('doctor'));
}

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());
        return redirect()->route('doctors.index');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->route('doctors.index');
    }
}