<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::latest()->paginate(10);
        return view('siswa.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'required|string|max:50',
        ],[
            'nama.required' => 'Nama siswa harus diisi',
            'nama.max' => 'Nama maksimal 100 karakter',
            'kelas.required' => 'Kelas harus diisi',
            'jurusan.required' => 'Jurusan harus diisi',
        ]);
        Siswa::create($validatedData);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
 public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'required|string|max:50',
        ], [
            'nama.required' => 'Nama siswa harus diisi',
            'nama.max' => 'Nama maksimal 100 karakter',
            'kelas.required' => 'Kelas harus diisi',
            'jurusan.required' => 'Jurusan harus diisi',
        ]);

        $siswa->update($validatedData);

        return redirect()->route('siswa.index')
                         ->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        
        return redirect()->route('siswa.index')
                         ->with('success', 'Data siswa berhasil dihapus!');
    }
}