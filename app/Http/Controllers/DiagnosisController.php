<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    // Carga los diagnósticos con la información del paciente y el doctor
    $diagnoses = \App\Models\Diagnosis::with(['patient', 'doctor'])->latest()->get();
    return view('diagnoses.index', compact('diagnoses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $patients = \App\Models\Patient::all();
    $doctors = \App\Models\Doctor::all();
    return view('diagnoses.create', compact('patients', 'doctors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // Validación básica para evitar errores
    $request->validate([
        'patient_id' => 'required',
        'doctor_id' => 'required',
        'description' => 'required',
        'severity' => 'required',
    ]);

    \App\Models\Diagnosis::create($request->all());
    return redirect()->route('diagnoses.index')->with('success', 'Diagnóstico registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Diagnosis $diagnosis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $diagnosis = \App\Models\Diagnosis::findOrFail($id);
    $patients = \App\Models\Patient::all();
    $doctors = \App\Models\Doctor::all();
    return view('diagnoses.edit', compact('diagnosis', 'patients', 'doctors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    $diagnosis = \App\Models\Diagnosis::findOrFail($id);
    $diagnosis->update($request->all());
    return redirect()->route('diagnoses.index')->with('success', 'Diagnóstico actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    \App\Models\Diagnosis::findOrFail($id)->delete();
    return redirect()->route('diagnoses.index')->with('success', 'Diagnóstico eliminado');
    }
}
