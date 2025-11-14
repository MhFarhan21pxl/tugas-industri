<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    /**
     * Menampilkan daftar semua major.
     */
    public function index()
    {
        $majors = Major::all();
        return view('majors.index', compact('majors'));
    }

    /**
     * Menampilkan form untuk menambah major baru.
     */
    public function create()
    {
        return view('majors.create');
    }

    /**
     * Menyimpan major baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'major_name' => 'required|string|max:255',
        ]);

        Major::create($request->all());

        return redirect()->route('majors.index')
            ->with('success', 'Major berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit major berdasarkan ID.
     */
    public function edit(Major $major)
    {
        return view('majors.edit', compact('major'));
    }

    /**
     * Memperbarui major tertentu di database.
     */
    public function update(Request $request, Major $major)
    {
        // Validasi input
        $request->validate([
            'major_name' => 'required|string|max:255',
        ]);

        $major->update($request->all());

        return redirect()->route('majors.index')
            ->with('success', 'Major berhasil diperbarui!');
    }

    /**
     * Menghapus major tertentu dari database.
     */
    public function destroy(Major $major)
    {
        $major->delete();

        return redirect()->route('majors.index')
            ->with('success', 'Major berhasil dihapus!');
    }
}
