<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LokasiController extends Controller
{
    public function index()
    {
        $title = 'Lokasi Arum Bromo Villas';

        $reviews = DB::table('review')
            ->orderByDesc('id_review')
            ->paginate(6);

        $totalReview = DB::table('review')->count();

        $rataRating = DB::table('review')->avg('rating') ?? 0;

        return view('lokasi.index', compact(
            'title',
            'reviews',
            'totalReview',
            'rataRating'
        ));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'rating' => 'required|integer|between:1,5',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'keterangan.required' => 'Review wajib diisi.',
            'rating.required' => 'Silakan pilih rating terlebih dahulu.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
        ]);

        DB::table('review')->insert([
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'rating' => $request->rating,
            'created_at' => now(),
        ]);

        return redirect()
            ->route('lokasi.index')
            ->with('success', 'Terima kasih! Review Anda berhasil dikirim.')
            ->withFragment('review');
    }
}