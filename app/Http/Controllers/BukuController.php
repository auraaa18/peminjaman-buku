<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Buku::with('kategori')->get();
        $databasePath = config('database.connections.sqlite.database');
        \Illuminate\Support\Facades\Log::info('BukuController@index', [
            'db_path' => $databasePath,
            'count' => $books->count(),
            'ids' => $books->pluck('id_buku')->toArray(),
            'connection' => config('database.default'),
        ]);

        return view('admin.buku.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Kategori::all();
        return view('admin.buku.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul_buku' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:'.date('Y'),
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('img'), $imageName);
            $data['gambar'] = 'img/' . $imageName;
        }

        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Buku::findOrFail($id);
        $categories = Kategori::all();
        return view('admin.buku.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul_buku' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:'.date('Y'),
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $book = Buku::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($book->gambar && File::exists(public_path($book->gambar))) {
                File::delete(public_path($book->gambar));
            }

            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('img'), $imageName);
            $data['gambar'] = 'img/' . $imageName;
        }

        $book->update($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \Illuminate\Support\Facades\Log::info('BukuController@destroy started', ['id' => $id]);
        try {
            DB::beginTransaction();
            $book = Buku::findOrFail($id);
            
            // Delete related loan details first to satisfy foreign key constraints
            $book->detailPeminjaman()->delete();

            // Delete image if exists
            if ($book->gambar && File::exists(public_path($book->gambar))) {
                File::delete(public_path($book->gambar));
            }

            $book->delete();

            DB::commit();
            \Illuminate\Support\Facades\Log::info('BukuController@destroy committed', ['id' => $id]);
            return redirect()->route('buku.index')->with('success', 'Buku dan riwayat terkait berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('BukuController@destroy failed', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('buku.index')->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }
}
