<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewaController extends Controller
{
    /**
     * Menampilkan daftar review.
     */
    public function index(Request $request)
    {
        $title = 'Manajemen Review';

        $query = DB::table('review');

        // Pencarian nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama', 'like', "%{$search}%");
        }

        // Filter berdasarkan rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Mengambil data review
        $reviews = $query
            ->orderByDesc('id_review')
            ->paginate(10)
            ->withQueryString();

        // Statistik review
        $stats = [
            'total' => DB::table('review')->count(),
            'rating_5' => DB::table('review')->where('rating', 5)->count(),
            'rating_4' => DB::table('review')->where('rating', 4)->count(),
            'rata_rata' => DB::table('review')->avg('rating') ?? 0,
        ];

        $content = 'adminarum.review.index';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'reviews',
            'stats'
        ));
    }

    /**
     * Menampilkan halaman tambah review.
     */
    public function create()
    {
        $title = 'Tambah Review';

        $content = 'adminarum.review.create';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content'
        ));
    }

    /**
     * Menyimpan review baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'rating' => 'required|integer|between:1,5',
        ]);

        DB::table('review')->insert([
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'rating' => $request->rating,
            'created_at' => now(),
        ]);

        return redirect()
            ->route('adminarum.review.index')
            ->with('success', 'Review berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail review.
     */
    public function show($id)
    {
        $title = 'Detail Review';

        $review = DB::table('review')
            ->where('id_review', $id)
            ->first();

        if (!$review) {
            return redirect()
                ->route('adminarum.review.index')
                ->with('error', 'Data review tidak ditemukan.');
        }

        $content = 'adminarum.review.show';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'review'
        ));
    }

    /**
     * Menampilkan halaman edit review.
     */
    public function edit($id)
    {
        $title = 'Edit Review';

        $review = DB::table('review')
            ->where('id_review', $id)
            ->first();

        if (!$review) {
            return redirect()
                ->route('adminarum.review.index')
                ->with('error', 'Data review tidak ditemukan.');
        }

        $content = 'adminarum.review.edit';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'review'
        ));
    }

    /**
     * Memperbarui data review.
     */
    public function update(Request $request, $id)
    {
        $review = DB::table('review')
            ->where('id_review', $id)
            ->first();

        if (!$review) {
            return redirect()
                ->route('adminarum.review.index')
                ->with('error', 'Data review tidak ditemukan.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'rating' => 'required|integer|between:1,5',
        ]);

        DB::table('review')
            ->where('id_review', $id)
            ->update([
                'nama' => $request->nama,
                'keterangan' => $request->keterangan,
                'rating' => $request->rating,
            ]);

        return redirect()
            ->route('adminarum.review.index')
            ->with('success', 'Review berhasil diperbarui.');
    }

    /**
     * Menghapus data review.
     */
    public function destroy($id)
    {
        $review = DB::table('review')
            ->where('id_review', $id)
            ->first();

        if (!$review) {
            return redirect()
                ->route('adminarum.review.index')
                ->with('error', 'Data review tidak ditemukan.');
        }

        DB::table('review')
            ->where('id_review', $id)
            ->delete();

        return redirect()
            ->route('adminarum.review.index')
            ->with('success', 'Review berhasil dihapus.');
    }
}