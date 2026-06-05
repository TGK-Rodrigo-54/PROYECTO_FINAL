<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
{
    $appointments = Appointment::with(['patient', 'doctor'])->get();
    return view('appointments.index', compact('appointments'));
}

      // Se los pasamos a la vista create. Si no se hace esto, explota con "Undefined variable"
      public function create()
    {
    // Recuperamos todos los pacientes y doctores
    $patients = \App\Models\Patient::all();
    $doctors = \App\Models\Doctor::all();
    
    // Los enviamos a la vista 'appointments.create'
    return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
{
    // 1. Validamos los datos mínimos para asegurarnos de que no lleguen vacíos
    $request->validate([
        'date' => 'required',
        'patient_id' => 'required',
        'doctor_id' => 'required',
        'reason' => 'required',
        'room' => 'required',
        'status' => 'required',
    ]);

    // 2. Creamos el objeto manualmente asignando cada campo de tu migración
    $appointment = new Appointment();
    
    // Formateamos la fecha del input (YYYY-MM-DDTHH:MM) al formato que MySQL entiende (YYYY-MM-DD HH:MM:SS)
    $appointment->date = date('Y-m-d H:i:s', strtotime($request->date));
    
    $appointment->patient_id = $request->patient_id;
    $appointment->doctor_id = $request->doctor_id;
    $appointment->reason = $request->reason;
    $appointment->room = $request->room;
    $appointment->status = $request->status;
    
    // Si observaciones viene vacío, le ponemos un texto o lo dejamos null
    $appointment->observations = $request->observations ?? '';

    // 3. Guardamos en la base de datos
    $appointment->save();

    // 4. Redireccionamos al listado
    return redirect()->route('appointments.index');
}

    public function edit($id)
    {
    $appointment = \App\Models\Appointment::findOrFail($id);
    $patients = \App\Models\Patient::all();
    $doctors = \App\Models\Doctor::all();
    
    return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update($request->all());
        return redirect()->route('appointments.index');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        return redirect()->route('appointments.index');
    }
}