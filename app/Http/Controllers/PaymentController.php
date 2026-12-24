<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Memeriksa akses customer terhadap booking.
     */
    private function findBooking($bookingCode)
    {
        $userId = session('id_user');

        $query = DB::table('bookings')
            ->where('booking_code', $bookingCode);

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            if (session('guest_booking_code') !== $bookingCode) {
                abort(403);
            }

            $query->whereNull('user_id');
        }

        return $query->firstOrFail();
    }

    /**
     * Halaman pilihan pembayaran.
     */
    public function create($bookingCode)
    {
        $booking = $this->findBooking($bookingCode);

        if ($booking->status !== 'pending') {
            return redirect()
                ->route('booking.detail', $bookingCode)
                ->with('error', 'Booking tidak dapat dibayar.');
        }

        if (
            $booking->expires_at &&
            Carbon::parse($booking->expires_at)->isPast()
        ) {
            return redirect()
                ->route('booking.detail', $bookingCode)
                ->with('error', 'Waktu pembayaran telah berakhir.');
        }

        $paymentMethods = DB::table('payment_methods')
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        $payment = DB::table('payments')
            ->where('booking_id', $booking->id)
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        $selectedMethod = null;

        if ($payment && $payment->payment_method_id) {
            $selectedMethod = DB::table('payment_methods')
                ->where('id', $payment->payment_method_id)
                ->where('status', 'active')
                ->first();
        }

        return view('booking.payment', [
            'title' => 'Pembayaran - Arum Bromo Villas',
            'booking' => $booking,
            'paymentMethods' => $paymentMethods,
            'payment' => $payment,
            'selectedMethod' => $selectedMethod,
        ]);
    }

    /**
     * Memilih metode pembayaran.
     */
    public function selectMethod(Request $request, $bookingCode)
    {
        $booking = $this->findBooking($bookingCode);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking tidak dapat dibayar.');
        }

        if (
            $booking->expires_at &&
            Carbon::parse($booking->expires_at)->isPast()
        ) {
            return back()->with('error', 'Waktu pembayaran telah berakhir.');
        }

        $validated = $request->validate([
            'payment_method_id' => [
                'required',
                'integer',
                'exists:payment_methods,id',
            ],
        ]);

        $method = DB::table('payment_methods')
            ->where('id', $validated['payment_method_id'])
            ->where('status', 'active')
            ->first();

        if (!$method) {
            return back()->with('error', 'Metode pembayaran tidak tersedia.');
        }

        DB::transaction(function () use ($booking, $method) {

            $payment = DB::table('payments')
                ->where('booking_id', $booking->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            $data = [
                'gateway' => 'manual',
                'payment_method_id' => $method->id,
                'amount' => $booking->total_amount,
                'updated_at' => now(),
            ];

            if ($payment) {
                // Jika metode diganti, hapus bukti pembayaran sebelumnya.
                if (
                    $payment->payment_method_id != $method->id &&
                    $payment->proof_image
                ) {
                    Storage::disk('public')->delete($payment->proof_image);

                    $data['proof_image'] = null;
                }

                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update($data);
            } else {
                do {
                    $paymentCode = 'PAY-' . strtoupper(Str::random(12));

                    $exists = DB::table('payments')
                        ->where('payment_code', $paymentCode)
                        ->exists();

                } while ($exists);

                DB::table('payments')->insert(array_merge($data, [
                    'booking_id' => $booking->id,
                    'payment_code' => $paymentCode,
                    'status' => 'pending',
                    'created_at' => now(),
                ]));
            }
        });

        return redirect()
            ->route('payment.create', $bookingCode)
            ->with('success', 'Metode pembayaran berhasil dipilih.');
    }

    /**
     * Mengunggah bukti pembayaran.
     */
    /**
 * Mengunggah bukti pembayaran.
 */
public function uploadProof(Request $request, $bookingCode)
{
    $booking = $this->findBooking($bookingCode);

    if ($booking->status !== 'pending') {
        return back()->with('error', 'Booking tidak dapat dibayar.');
    }

    if (
        $booking->expires_at &&
        Carbon::parse($booking->expires_at)->isPast()
    ) {
        return back()->with('error', 'Waktu pembayaran telah berakhir.');
    }

    $request->validate([
        'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $payment = DB::table('payments')
        ->where('booking_id', $booking->id)
        ->where('status', 'pending')
        ->whereNotNull('payment_method_id')
        ->latest('id')
        ->first();

    if (!$payment) {
        return back()->with(
            'error',
            'Pilih metode pembayaran terlebih dahulu.'
        );
    }

    $path = $request->file('proof_image')
        ->store('payments/proofs', 'public');

    if ($payment->proof_image) {
        Storage::disk('public')->delete($payment->proof_image);
    }

    DB::table('payments')
        ->where('id', $payment->id)
        ->update([
            'proof_image' => $path,
            'updated_at' => now(),
        ]);

    // Simpan kode booking guest agar dapat mengakses halaman struk.
    if (!$booking->user_id) {
        session(['guest_booking_code' => $bookingCode]);
    }

    // Arahkan langsung ke halaman struk pembayaran.
    return redirect()
        ->route('payment.receipt', $bookingCode)
        ->with('success', 'Bukti pembayaran berhasil diunggah.');
}

    /**
 * Halaman struk pembayaran.
 */
public function receipt($bookingCode)
{
    $booking = $this->findBooking($bookingCode);

    $payment = DB::table('payments')
        ->where('booking_id', $booking->id)
        ->latest('id')
        ->first();

    if (!$payment || !$payment->proof_image) {
        return redirect()
            ->route('payment.create', $bookingCode)
            ->with('error', 'Bukti pembayaran belum diunggah.');
    }

    $selectedMethod = DB::table('payment_methods')
        ->where('id', $payment->payment_method_id)
        ->first();

    return view('booking.payment-receipt', [
        'title' => 'Struk Pembayaran - Arum Bromo Villas',
        'booking' => $booking,
        'payment' => $payment,
        'selectedMethod' => $selectedMethod,
    ]);
}
    /**
     * Konfirmasi booking melalui WhatsApp.
     */
    public function whatsappConfirmation($bookingCode)
    {
        $booking = $this->findBooking($bookingCode);

        // Mengambil data pembayaran tanpa Eloquent.
        $payment = DB::table('payments')
            ->where('booking_id', $booking->id)
            ->latest('id')
            ->first();

        if (!$payment || !$payment->proof_image) {
            return redirect()
                ->route('payment.create', $bookingCode)
                ->with('error', 'Silakan unggah bukti pembayaran terlebih dahulu.');
        }

        // Mengambil nama pelanggan.
        $customerName = $booking->guest_name ?? null;

        if ($booking->user_id) {
            $user = DB::table('users')
                ->where('id', $booking->user_id)
                ->first();

            if ($user) {
                $customerName = $user->nama
                    ?? $user->name
                    ?? $user->username
                    ?? $customerName;
            }
        }

        $customerName = $customerName ?: 'Pelanggan';

        // Mengambil nama metode pembayaran.
        $method = null;

        if ($payment->payment_method_id) {
            $method = DB::table('payment_methods')
                ->where('id', $payment->payment_method_id)
                ->first();
        }

        $paymentMethod = $method->name ?? 'Belum dipilih';

        $adminNumber = config('services.whatsapp.admin_number');

        if (!$adminNumber) {
            return redirect()
                ->route('payment.create', $bookingCode)
                ->with('error', 'Nomor WhatsApp admin belum dikonfigurasi.');
        }

        // Membuat pesan WhatsApp.
        $message = "Halo Admin Arum Bromo Villas, saya ingin mengonfirmasi pesanan.\n\n";

        $message .= "KODE BOOKING: {$booking->booking_code}\n";
        $message .= "Nama: {$customerName}\n";
        $message .= "Check-in: {$booking->check_in}\n";
        $message .= "Check-out: {$booking->check_out}\n";
        $message .= "Jumlah Tamu: {$booking->total_guests} orang\n";
        $message .= "Total Malam: {$booking->total_nights} malam\n";

        $message .= "Total Pembayaran: Rp "
            . number_format($booking->total_amount, 0, ',', '.') . "\n";

        $message .= "Metode Pembayaran: {$paymentMethod}\n\n";

        $message .= "Saya sudah melakukan pembayaran melalui website. ";
        $message .= "Terima kasih.";

        $whatsappUrl = 'https://wa.me/' . $adminNumber
            . '?text=' . urlencode($message);

        return redirect()->away($whatsappUrl);
    }
}
