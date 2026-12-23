<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentaController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index(Request $request)
    {
        $title = 'Manajemen Pembayaran';

        $query = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->leftJoin('payment_methods', 'payments.payment_method_id', '=', 'payment_methods.id')
            ->select(
                'payments.*',
                'bookings.booking_code',
                'payment_methods.name as payment_method_name'
            );

        // Pencarian pembayaran
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payments.payment_code', 'like', "%{$search}%")
                    ->orWhere('payments.midtrans_order_id', 'like', "%{$search}%")
                    ->orWhere('payments.transaction_id', 'like', "%{$search}%")
                    ->orWhere('bookings.booking_code', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('payments.status', $request->status);
        }

        // Data pembayaran
        $payments = $query
            ->orderByDesc('payments.id')
            ->paginate(10)
            ->withQueryString();

        // Statistik pembayaran
        $stats = [
            'total' => DB::table('payments')->count(),
            'pending' => DB::table('payments')->where('status', 'pending')->count(),
            'verified' => DB::table('payments')->where('status', 'verified')->count(),
            'rejected' => DB::table('payments')->where('status', 'rejected')->count(),
            'refunded' => DB::table('payments')->where('status', 'refunded')->count(),
        ];

        $content = 'adminarum.payment.index';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'payments',
            'stats'
        ));
    }

    // Menampilkan detail pembayaran
    public function show($id)
    {
        $title = 'Detail Pembayaran';

        $payment = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->leftJoin('payment_methods', 'payments.payment_method_id', '=', 'payment_methods.id')
            ->select(
                'payments.*',
                'bookings.booking_code',
                'bookings.check_in',
                'bookings.check_out',
                'bookings.total_guests',
                'bookings.total_nights',
                'bookings.total_amount as booking_total_amount',
                'bookings.status as booking_status',
                'payment_methods.name as payment_method_name',
                'payment_methods.bank_name',
                'payment_methods.account_number',
                'payment_methods.account_name'
            )
            ->where('payments.id', $id)
            ->first();

        // Jika pembayaran tidak ditemukan
        if (!$payment) {
            return redirect()
                ->route('adminarum.payment.index')
                ->with('error', 'Data pembayaran tidak ditemukan.');
        }

        // Mengubah JSON response Midtrans menjadi array
        $payment->response_payload = $payment->response_payload
            ? json_decode($payment->response_payload, true)
            : [];

        // ID admin yang melakukan verifikasi
        $payment->verified_admin = $payment->verified_by ?? null;

        $content = 'adminarum.payment.show';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'payment'
        ));
    }
}