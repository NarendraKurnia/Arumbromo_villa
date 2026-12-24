<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentMethodaController extends Controller
{
    public function index()
    {
        $title = 'Manajemen Metode Pembayaran';

        $paymentMethods = DB::table('payment_methods')
            ->orderByDesc('created_at')
            ->get();

        $totalMetode = DB::table('payment_methods')->count();

        $metodeAktif = DB::table('payment_methods')
            ->where('status', 'active')
            ->count();

        $metodeNonaktif = DB::table('payment_methods')
            ->where('status', 'inactive')
            ->count();

        $content = 'adminarum.payment_methods.index';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'paymentMethods',
            'totalMetode',
            'metodeAktif',
            'metodeNonaktif'
        ));
    }

    public function create()
    {
        $title = 'Tambah Metode Pembayaran';
        $content = 'adminarum.payment_methods.create';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:100',
            'account_name' => 'nullable|string|max:150',
            'instructions' => 'nullable|string',
            'qr_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $qrImage = null;

        if ($request->hasFile('qr_image')) {
            $qrImage = $request->file('qr_image')
                ->store('payment-methods', 'public');
        }

        DB::table('payment_methods')->insert([
            'name' => $validated['name'],
            'bank_name' => $validated['bank_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'account_name' => $validated['account_name'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'qr_image' => $qrImage,
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('adminarum.payment_methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $title = 'Edit Metode Pembayaran';

        $paymentMethod = DB::table('payment_methods')
            ->where('id', $id)
            ->first();

        if (!$paymentMethod) {
            return redirect()
                ->route('adminarum.payment_methods.index')
                ->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        $content = 'adminarum.payment_methods.edit';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'paymentMethod'
        ));
    }

    public function update(Request $request, $id)
    {
        $paymentMethod = DB::table('payment_methods')
            ->where('id', $id)
            ->first();

        if (!$paymentMethod) {
            return redirect()
                ->route('adminarum.payment_methods.index')
                ->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:100',
            'account_name' => 'nullable|string|max:150',
            'instructions' => 'nullable|string',
            'qr_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $qrImage = $paymentMethod->qr_image;

        if ($request->hasFile('qr_image')) {
            if ($qrImage) {
                Storage::disk('public')->delete($qrImage);
            }

            $qrImage = $request->file('qr_image')
                ->store('payment-methods', 'public');
        }

        DB::table('payment_methods')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'bank_name' => $validated['bank_name'] ?? null,
                'account_number' => $validated['account_number'] ?? null,
                'account_name' => $validated['account_name'] ?? null,
                'instructions' => $validated['instructions'] ?? null,
                'qr_image' => $qrImage,
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('adminarum.payment_methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $paymentMethod = DB::table('payment_methods')
            ->where('id', $id)
            ->first();

        if (!$paymentMethod) {
            return redirect()
                ->route('adminarum.payment_methods.index')
                ->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // Cegah penghapusan jika metode sudah digunakan transaksi.
        $used = DB::table('payments')
            ->where('payment_method_id', $id)
            ->exists();

        if ($used) {
            return redirect()
                ->route('adminarum.payment_methods.index')
                ->with('error', 'Metode pembayaran sudah digunakan dalam transaksi. Nonaktifkan metode tersebut jika tidak ingin digunakan lagi.');
        }

        if ($paymentMethod->qr_image) {
            Storage::disk('public')->delete($paymentMethod->qr_image);
        }

        DB::table('payment_methods')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('adminarum.payment_methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
