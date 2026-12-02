<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    private array $rules = [
        'user_id'  => 'required|uuid',
        'judul'    => 'required|string|max:255',
        'isi'      => 'required|string',
        'tanggal'  => 'required|date_format:Y-m-d',
        'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya',
    ];

    // GET /api/catatan
    public function index()
    {
        $data = Catatan::orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar catatan',
            'data'    => $data,
        ], 200);
    }

    // POST /api/catatan
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules);
        $catatan = Catatan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil ditambahkan',
            'data'    => $catatan,
        ], 201);
    }

    // GET /api/catatan/{id}
    public function show(string $id)
    {
        $catatan = Catatan::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail catatan',
            'data'    => $catatan,
        ], 200);
    }

    // PUT /api/catatan/{id}
    public function update(Request $request, string $id)
    {
        $catatan = Catatan::findOrFail($id);
        $validated = $request->validate($this->rules);
        $catatan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil diperbarui',
            'data'    => $catatan,
        ], 200);
    }

    // DELETE /api/catatan/{id}
    public function destroy(string $id)
    {
        Catatan::findOrFail($id)->delete();

        return response()->noContent();
    }
}
