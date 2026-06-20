<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR STAFF
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $staff = User::where('role', 'staff')
                    ->latest()
                    ->get();

        return view('admin.staff', compact('staff'));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN TAMBAH STAFF
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.tambah_staff');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN STAFF
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nik'      => 'required|string|max:20|unique:users,nik',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'jabatan'  => 'required|string|max:100',
            'no_hp'    => 'required|string|max:15',
            'alamat'   => 'required|string',
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        User::create([
            'nama'     => $request->nama,
            'nik'      => $request->nik,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'staff',
            'jabatan'  => $request->jabatan,
            'no_hp'    => $request->no_hp,
            'alamat'   => $request->alamat,
            'status'   => $request->status,
        ]);

        return redirect()
                ->route('staff')
                ->with('success', 'Staff berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT STAFF
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $staff = User::findOrFail($id);
        return view('admin.staff-edit', compact('staff'));
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES UPDATE STAFF
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'nik'      => 'required|string|max:20|unique:users,nik,' . $id . ',id',
            'email'    => 'required|email|unique:users,email,' . $id . ',id',
            'jabatan'  => 'required|string|max:100',
            'no_hp'    => 'required|string|max:15',
            'alamat'   => 'required|string',
            'status'   => 'required|in:Aktif,Nonaktif',
            'password' => 'nullable|min:8',
        ]);

        $data = $request->only(['nama', 'nik', 'email', 'jabatan', 'no_hp', 'alamat', 'status']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);

        return redirect()
                ->route('staff')
                ->with('success', 'Staff berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS STAFF
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return redirect()
                ->route('staff')
                ->with('success', 'Staff berhasil dihapus');
    }
}