<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use Illuminate\Validation\Rule;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::all();
        return view('page.resident.index', [
            'residents' => $residents,
        ]);
    }
    public function create()
    {
        return view('page.resident.create');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nis' => ['required', 'min:5', 'max:10'],
            'nama' => ['required', 'min:5', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['required', 'string'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:100'],
            'status' => ['required', Rule::in(['active', 'moved', 'deceased'])]
        ]);
        Resident::create($validatedData);

        return redirect('/resident')->with('succes', 'Berhasil Menambahkan Data');
    }
    public function edit($id)
    {
        $resident = Resident::findOrFail($id);
        return view('page.resident.create', [
            'resident' => $resident,
        ]);
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nis' => ['required', 'min:5', 'max:10'],
            'nama' => ['required', 'min:5', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['required', 'string'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:100'],
            'status' => ['required', Rule::in(['active', 'moved', 'deceased'])]
        ]);
        Resident::findOrFail($id)->update($request->validated());

        return redirect('/resident')->with('succes', 'Berhasil Mengubah Data');
    }
    public function destroy($id)
    {
        $resident = Resident::findOrFail($id);
        $resident->delete();

        return redirect('/resident')->with('success', 'Berhasil Menghapus Data');
    }
}
