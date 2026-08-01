<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\File;

class KaryawanController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'semua');
        $query = Employee::where('jabatan', '!=', 'boss')->orderBy('id', 'desc');

        if ($filter !== 'semua') {
            $query->where('jabatan', $filter);
        }

        $employees = $query->get();

        return view('karyawan.index', compact('employees', 'filter'));
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'nomor_hp' => 'required|string|max:20',
            'jabatan' => 'required|string|not_in:boss',
            'tanggal_masuk' => 'required|date',
            'gaji' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/employee');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }
            $file->move($destinationPath, $filename);
            $fotoPath = 'uploads/employee/' . $filename;
        }

        Employee::create([
            'nama_karyawan' => $request->nama_karyawan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
            'jabatan' => $request->jabatan,
            'tanggal_masuk' => $request->tanggal_masuk,
            'gaji' => $request->gaji,
            'status' => $request->status,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('karyawan.index')->with('swal_success', 'Data karyawan baru berhasil disimpan!');
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'nomor_hp' => 'required|string|max:20',
            'jabatan' => 'required|string|not_in:boss',
            'tanggal_masuk' => 'required|date',
            'gaji' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = $employee->foto;
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($employee->foto && File::exists(public_path($employee->foto))) {
                File::delete(public_path($employee->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/employee');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }
            $file->move($destinationPath, $filename);
            $fotoPath = 'uploads/employee/' . $filename;
        }

        $employee->update([
            'nama_karyawan' => $request->nama_karyawan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
            'jabatan' => $request->jabatan,
            'tanggal_masuk' => $request->tanggal_masuk,
            'gaji' => $request->gaji,
            'status' => $request->status,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('karyawan.index')->with('swal_success', 'Data karyawan berhasil diperbarui!');
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        // Delete photo if exists
        if ($employee->foto && File::exists(public_path($employee->foto))) {
            File::delete(public_path($employee->foto));
        }

        $employee->delete();

        return redirect()->route('karyawan.index')->with('swal_success', 'Data karyawan berhasil dihapus!');
    }
}
