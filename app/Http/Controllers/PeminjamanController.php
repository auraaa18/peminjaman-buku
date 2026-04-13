<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Buku::with('kategori')->get();
        $students = Siswa::all();
        return view('siswa.peminjaman.index', compact('books', 'students'));
    }

    /**
     * Display the borrowing history.
     */
    public function history()
    {
        $transactions = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])->latest()->get();
        return view('siswa.peminjaman.history', compact('transactions'));
    }

    /**
     * Display the active loans for return.
     */
    public function pengembalian()
    {
        $transactions = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])
            ->where('status', 'Dipinjam')
            ->latest()
            ->get();
        return view('siswa.peminjaman.pengembalian', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Siswa::all();
        $books = Buku::where('stok', '>', 0)->get();
        return view('siswa.peminjaman.create', compact('students', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'nullable|exists:siswa,id_siswa',
            'id_buku' => 'required|array|min:1',
            'id_buku.*' => 'required|exists:buku,id_buku',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        try {
            DB::beginTransaction();

            $id_siswa = $request->id_siswa ?: Siswa::first()->id_siswa;

            $peminjaman = Peminjaman::create([
                'id_siswa' => $id_siswa,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'Dipinjam',
            ]);

            foreach ($request->id_buku as $id_buku) {
                $buku = Buku::findOrFail($id_buku);
                if ($buku->stok <= 0) {
                    throw new \Exception("Stok buku '{$buku->judul_buku}' habis.");
                }

                // Check restriction: only 1 book of the same kind if not returned yet
                $activeLoan = Peminjaman::where('id_siswa', $request->id_siswa)
                    ->where('status', 'Dipinjam')
                    ->whereHas('detailPeminjaman', function ($query) use ($id_buku) {
                        $query->where('id_buku', $id_buku);
                    })->exists();

                if ($activeLoan) {
                    throw new \Exception("Anda masih meminjam buku '{$buku->judul_buku}' dan belum dikembalikan.");
                }

                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id_peminjaman,
                    'id_buku' => $id_buku,
                    'jumlah' => 1,
                ]);

                $buku->decrement('stok');
            }

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaction = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])->findOrFail($id);
        return view('siswa.peminjaman.show', compact('transaction'));
    }

    /**
     * Update the status of the transaction.
     */
    public function updateStatus(Request $request, string $id)
    {
        $transaction = Peminjaman::findOrFail($id);
        
        if ($transaction->status === 'Dipinjam') {
            try {
                DB::beginTransaction();

                $transaction->update(['status' => 'Dikembalikan']);

                foreach ($transaction->detailPeminjaman as $detail) {
                    $detail->buku->increment('stok');
                }

                DB::commit();
                return redirect()->route('peminjaman.index')->with('success', 'Buku telah dikembalikan dan stok diperbarui.');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Gagal memperbarui status.']);
            }
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            $transaction = Peminjaman::findOrFail($id);
            
            // Return stock if transaction status is 'Dipinjam'
            if ($transaction->status === 'Dipinjam') {
                foreach ($transaction->detailPeminjaman as $detail) {
                    $detail->buku->increment('stok');
                }
            }

            // Delete related details first due to foreign key constraints
            $transaction->detailPeminjaman()->delete();
            
            // Delete the transaction
            $transaction->delete();

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('peminjaman.index')->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}
