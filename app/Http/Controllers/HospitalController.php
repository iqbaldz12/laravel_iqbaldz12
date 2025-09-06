<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index()
    {
        return view('pages.hospitals');
    }

     public function data()
    {
        $rows = Hospital::query()
            ->select('id', 'name', 'email', 'phone', 'address')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json(['hospitals' => $rows]);
    }


    public function show(Hospital $hospital)
    {
        return response()->json([
            'data' => $hospital
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required','string','max:150'],
            'email'   => ['nullable','email','max:150'],
            'phone'   => ['nullable','string','max:30'],
            'address' => ['nullable','string','max:255'],
        ]);

        $hospital = Hospital::create($validated);

        return response()->json([
            'message'  => 'Rumah sakit berhasil ditambahkan.',
            'data'     => $hospital
        ], 201);
    }

    public function update(Request $request, Hospital $hospital)
    {
        $validated = $request->validate([
            'name'    => ['required','string','max:150'],
            'email'   => ['nullable','email','max:150'],
            'phone'   => ['nullable','string','max:30'],
            'address' => ['nullable','string','max:255'],
        ]);

        $hospital->update($validated);

        return response()->json([
            'message' => 'Rumah sakit berhasil diperbarui.',
            'data'    => $hospital
        ]);
    }

    public function destroy(Hospital $hospital)
    {
        $hospital->delete();

        return response()->json([
            'message' => 'Rumah sakit berhasil dihapus.'
        ]);
    }
}
