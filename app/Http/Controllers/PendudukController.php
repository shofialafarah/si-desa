<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendudukController extends Controller
{
    public function index()
    {
        $penduduk = Penduduk::with('user')->paginate(5);

        // dd($penduduk);

        return view('pages.penduduk.index', [
            'penduduk' => $penduduk,
        ]);
    }

    public function create()
    {
        return view('pages.penduduk.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nik'               => ['required', 'string', 'size:16', 'unique:penduduk,nik'],
            'nama'              => ['required', 'string', 'max:100'],
            'jenis_kelamin'     => ['required', Rule::in(['laki-laki', 'perempuan'])],
            'tanggal_lahir'     => ['required', 'date'],
            'tempat_lahir'      => ['required', 'string', 'max:100'],
            'alamat'            => ['required', 'string', 'max:700'],
            'agama'             => ['nullable', 'string', 'max:50'],
            'status_perkawinan' => ['required', Rule::in(['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])],
            'pekerjaan'         => ['nullable', 'string', 'max:100'],
            'telepon'           => ['nullable', 'string', 'max:15'],
            'status'            => ['required', Rule::in(['aktif', 'pindah', 'meninggal'])],
        ]);

        try {
            Penduduk::create($validatedData);
            return redirect('/penduduk')->with('success', 'Berhasil menambahkan data!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal menambahkan data: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $penduduk = Penduduk::findOrFail($id);

        return view('pages.penduduk.edit', [
            'penduduk' => $penduduk,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nik'               => ['required', 'string', 'size:16', 'unique:penduduk,nik,' . $id],
            'nama'              => ['required', 'string', 'max:100'],
            'jenis_kelamin'     => ['required', Rule::in(['laki-laki', 'perempuan'])],
            'tanggal_lahir'     => ['required', 'date'],
            'tempat_lahir'      => ['required', 'string', 'max:100'],
            'alamat'            => ['required', 'string', 'max:700'],
            'agama'             => ['nullable', 'string', 'max:50'],
            'status_perkawinan' => ['required', Rule::in(['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])],
            'pekerjaan'         => ['nullable', 'string', 'max:100'],
            'telepon'           => ['nullable', 'string', 'max:15'],
            'status'            => ['required', Rule::in(['aktif', 'pindah', 'meninggal'])],
        ]);

        try {
            Penduduk::findOrFail($id)->update($validatedData);
            return redirect('/penduduk')->with('success', 'Berhasil mengubah data!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal mengubah data: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $penduduk = Penduduk::findOrFail($id);
            $penduduk->delete();
            return redirect('/penduduk')->with('success', 'Berhasil menghapus data!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }
}