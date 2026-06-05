<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    // Cargamos la relación 'diagnosis' para poder mostrar datos del diagnóstico
    $treatments = \App\Models\Treatment::with('diagnosis')->latest()->get();
    return view('treatments.index', compact('treatments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $diagnoses = \App\Models\Diagnosis::all();
    $doctors = \App\Models\Doctor::all();
    return view('treatments.create', compact('diagnoses', 'doctors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validamos primero
    $data = $request->validate([
        'name' => 'required',
        'diagnosis_id' => 'required',
        'doctor_id' => 'required',
        'description' => 'required',
        'duration' => 'required',
        'administration_frequency' => 'required',
        'status' => 'required',
    ]);

    \App\Models\Treatment::create($data);
    
    return redirect()->route('treatments.index')->with('success', 'Tratamiento registrado correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(Treatment $treatment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $treatment = \App\Models\Treatment::findOrFail($id);
    $diagnoses = \App\Models\Diagnosis::all();
    $doctors = \App\Models\Doctor::all();
    return view('treatments.edit', compact('treatment', 'diagnoses', 'doctors'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    $treatment = \App\Models\Treatment::findOrFail($id);
    
    // Validamos los datos antes de actualizar
    $validated = $request->validate([
        'name' => 'required',
        'diagnosis_id' => 'required',
        'doctor_id' => 'required',
        'description' => 'required',
        'duration' => 'required',
        'administration_frequency' => 'required',
        'status' => 'required',
    ]);

    $treatment->update($validated);
    
    return redirect()->route('treatments.index')->with('success', 'Tratamiento actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $treatment = \App\Models\Treatment::findOrFail($id);
    $treatment->delete();

    return redirect()->route('treatments.index')->with('success', 'Tratamiento eliminado correctamente');
    }
}
