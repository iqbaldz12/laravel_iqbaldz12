<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        // untuk select filter & modal
        $hospitals = Hospital::orderBy('name')->get(['id','name']);
        return view('pages.patients', compact('hospitals'));
    }

    public function filter(Request $request)
    {
        $q = Patient::query()
            ->select('id','hospital_id','name','phone','address')
            ->when($request->filled('hospital_id'), function($qq) use ($request) {
                $qq->where('hospital_id', $request->hospital_id);
            })
            ->orderBy('name');

        return response()->json([
            'patients' => $q->get()
        ]);
    }

    public function show(Patient $patient)
    {
        return response()->json(['data' => $patient]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'hospital_id' => ['required','exists:hospitals,id'],
            'name'        => ['required','string','max:150'],
            'phone'       => ['nullable','string','max:30'],
            'address'     => ['nullable','string','max:255'],
        ]);

        $patient = Patient::create($data);

        return response()->json([
            'message' => 'Pasien berhasil ditambahkan.',
            'data'    => $patient
        ], 201);
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'hospital_id' => ['required','exists:hospitals,id'],
            'name'        => ['required','string','max:150'],
            'phone'       => ['nullable','string','max:30'],
            'address'     => ['nullable','string','max:255'],
        ]);

        $patient->update($data);

        return response()->json([
            'message' => 'Pasien berhasil diperbarui.',
            'data'    => $patient
        ]);
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json([
            'message' => 'Pasien berhasil dihapus.'
        ]);
    }
}
