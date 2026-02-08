<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function permintaan_akun_view()
    {
        $users = User::where('status', 'submitted')->paginate(5);
        $penduduk = Penduduk::where('user_id', null)->get();

        return view('pages.permintaan-akun.index', [
            'users'     => $users,
            'penduduk'  => $penduduk,
        ]);
    }

    public function account_approval(Request $request, $userId)
    {
        $request->validate([
            'for' => ['required', Rule::in(['approve', 'reject', 'activate', 'deactivate'])],
            'penduduk_id' => ['nullable', 'exists:penduduk,id']
        ]);

        $for = $request->input('for');

        $user = User::findOrFail($userId);

        if ($for == 'approve' || $for == 'activate') {
            $user->status = 'approved';
        } elseif ($for == 'reject') {
            $user->status = 'rejected';
        } elseif ($for == 'deactivate') {
            $user->status = 'inactive';
        }
        $user->save();

        if ($request->has('penduduk_id')) {
            Penduduk::where('id', $request->input('penduduk_id'))->update([
                'user_id' => $user->id,
            ]);
        }

        if ($for == 'activate') {
            return back()->with('success', 'Berhasil mengaktifkan akun');
        } elseif ($for == 'deactivate') {
            return back()->with('success', 'Berhasil menonaktifkan akun');
        } elseif ($for == 'approve') {
            return back()->with('success', 'Berhasil menyetujui akun');
        } elseif ($for == 'reject') {
            return back()->with('success', 'Berhasil menolak akun');
        }
    }


    public function daftar_akun_view()
    {
        $users = User::where('role_id', 2)->where('status', '!=', 'submitted')->paginate(5);

        return view('pages.daftar-akun.index', [
            'users' => $users,
        ]);
    }

    public function profil_view()
    {
        return view('pages.profil.index');
    }


    public function update_profil(Request $request, $userId)
    {
        $validatedData = $request->validate([
            'name'  => 'required|min:3',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = User::findOrFail($userId);
        $user->name = $request->input('name');

        if ($request->hasFile('photo')) {
            // hapus foto lama kalau ada
            if ($user->photo && Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }

            // bikin nama file pakai name user
            $safeName = str_replace(' ', '_', strtolower($user->name));
            $filename = 'photoProfile_' . $safeName . '.' . $request->file('photo')->getClientOriginalExtension();

            // simpan ke folder uploads (pakai storage/app/public/uploads)
            $path = $request->file('photo')->storeAs('public/uploads', $filename);

            // update DB
            $user->photo = $path;
        }

        $user->save();

        return back()->with('success', 'Berhasil mengubah data');
    }

    public function ubah_password_view()
    {
        return view('pages.profil.ubah-password');
    }

    public function ubah_password(Request $request, $userId)
    {
        $request->validate([
            'old_password'  => 'required|min:8',
            'new_password'  => 'required|min:8',
        ]);

        $user = User::findOrFail($userId);

        $currentPasswordIsValid = Hash::check($request->input('old_password'), $user->password);

        if ($currentPasswordIsValid) {
            $user->password = $request->input('new_password');
            $user->save();

            return back()->with('success', 'Berhasil mengubah password');
        }

        return back()->with('error', 'Gagal mengubah password, password lama tidak valid');
    }
}
