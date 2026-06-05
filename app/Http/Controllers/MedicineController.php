<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $medicines = \App\Models\Medicine::all();
    return view('medicines.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $treatments = \App\Models\Treatment::all();
    return view('medicines.create', compact('treatments'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1. Validar (siempre recomendado para evitar errores silenciosos)
    $data = $request->validate([
        'name' => 'required',
        'dosage' => 'required',
        'frequency' => 'required',
        'duration' => 'required',
        'treatment_id' => 'required',
        'supplier' => 'required',
        'side_effects' => 'nullable',
    ]);

    // 2. Guardar
    \App\Models\Medicine::create($data);

    // 3. Redirigir (¡esto es lo que evita la pantalla en blanco!)
    return redirect()->route('medicines.index')->with('success', 'Medicina guardada correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $medicine = \App\Models\Medicine::findOrFail($id);
    $treatments = \App\Models\Treatment::all();
    return view('medicines.edit', compact('medicine', 'treatments'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $medicine = \App\Models\Medicine::findOrFail($id);
    $medicine->update($request->all());
    return redirect()->route('medicines.index')->with('success', 'Medicina actualizada');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    \App\Models\Medicine::findOrFail($id)->delete();
    return redirect()->route('medicines.index')->with('success', 'Medicina eliminada');
}
}
