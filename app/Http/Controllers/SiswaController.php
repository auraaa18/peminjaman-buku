<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    /**
     * Display a listing of the members.
     */
    public function index()
    {
        $students = Siswa::latest()->get();
        return view('admin.siswa.index', compact('students'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create()
    {
        return view('admin.siswa.create');
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'password' => 'required|min:6',
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'password' => $request->password, // Password hashing is handled in the model cast
        ]);

        return redirect()->route('siswa.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(string $id)
    {
        $student = Siswa::findOrFail($id);
        return view('admin.siswa.edit', compact('student'));
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Siswa::findOrFail($id);
        
        $request->validate([
            'nis' => 'required|unique:siswa,nis,' . $id . ',id_siswa',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $student->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(string $id)
    {
        $student = Siswa::findOrFail($id);
        
        // Optional: Check if student has active loans before deleting
        if ($student->peminjaman()->where('status', 'Dipinjam')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang memiliki pinjaman aktif.');
        }

        $student->delete();
        return redirect()->route('siswa.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
