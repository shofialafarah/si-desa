<?php

namespace App\Http\Controllers;

use App\Models\RwUnit;
use Illuminate\Http\Request;

class RwController extends Controller
{
    public function index()
    {
        $rw_units = RwUnit::paginate(5);

        // dd($penduduk);

        return view('pages.rw-unit.index', [
            'rw_units' => $rw_units,
        ]);
    }

    public function create()
    {
        return view('pages.rw-unit.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'number'    => ['required', 'min:2', 'max:3'],
        ],[
            'number.required'
        ]);

        RwUnit::create($validatedData);

        return redirect('/rw-unit')->with('success', 'Berhasil menambahkan data');
    }

    public function edit($id)
    {
        $rw_unit = RwUnit::findOrFail($id);

        return view('pages.rw-unit.edit', [
            'rw_unit' => $rw_unit,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'number'    => ['required', 'min:2', 'max:3'],
        ]);

        RwUnit::findOrFail($id)->update($validatedData);

        return redirect('/rw-unit')->with('success', 'Berhasil mengubah data');
    }

    public function destroy($id)
    {
        try {
            $rw_unit = RwUnit::findOrFail($id);
            $rw_unit->delete();
            return redirect('/rw-unit')->with('success', 'Berhasil menghapus data!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }
}
