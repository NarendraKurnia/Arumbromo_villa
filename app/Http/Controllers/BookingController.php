<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

use App\Models\Voucher;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingDetail;

class BookingController extends Controller
{
    public function index(Request $request)
{
    $request->validate([
        'room_id' => 'required|integer|exists:rooms,id',
        'check_in' => 'nullable|date',
        'check_out' => 'nullable|date|after:check_in',
        'dewasa' => 'nullable|integer|min:1',
        'anak' => 'nullable|integer|min:0',
    ]);

    $user = session('id_user')
        ? User::find(session('id_user'))
        : null;

    $room = Room::with([
        'images',
        'seasonalPrices' => function ($query) {
            $query->where('status', 'active');
        }
    ])
    ->where('status', 'active')
    ->findOrFail($request->room_id);

    $checkIn = $request->check_in;

    if (!$checkIn) {
        $checkIn = Carbon::tomorrow()->toDateString();
    }

    $checkOut = $request->check_out;

    if (!$checkOut) {
        $checkOut = Carbon::parse($checkIn)
            ->addDay()
            ->toDateString();
    }
    $vouchers = Voucher::withCount([
    'redemptions as user_usage_count' => function ($query) use ($user) {
        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereRaw('1 = 0');
        }
    }
])
->where('status', 'active')
->where('start_date', '<=', now())
->where('end_date', '>=', now())
->where(function ($query) {
    $query->whereNull('usage_limit')
          ->orWhereColumn('used_count', '<', 'usage_limit');
})
->orderBy('discount_value', 'desc')
->get();

    return view('booking.index', [
        'title' => 'Pemesanan Kamar - Arum Bromo Villas',
        'user' => $user,
        'room' => $room,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'dewasa' => $request->dewasa ?? 1,
        'anak' => $request->anak ?? 0,
        'vouchers' => $vouchers,
    ]);
}
    /**
 * Membuat booking baru.
 */

public function store(Request $request)
{
    $userId = session('id_user');

    // Periksa akun apabila customer sudah login.
    $user = null;

    if ($userId) {
        $user = User::find($userId);

        if (!$user || $user->status !== 'active') {
            session()->forget([
                'id_user',
                'username',
                'nama',
                'role'
            ]);

            return redirect()->route('login')
                ->with('error', 'Akun tidak aktif.');
        }
    }

    // Validasi data booking.
    $rules = [
        'room_id' => 'required|integer|exists:rooms,id',
        'check_in' => 'required|date|after_or_equal:today',
        'check_out' => 'required|date|after:check_in',
        'dewasa' => 'required|integer|min:1',
        'anak' => 'nullable|integer|min:0',
        'quantity' => 'required|integer|min:1',
        'voucher_id' => 'nullable|integer|exists:vouchers,id',
    ];

    // Validasi informasi tamu jika belum login.
    if (!$userId) {
        $rules['guest_name'] = 'required|string|max:150';
        $rules['guest_email'] = 'required|email|max:150';
        $rules['guest_phone'] = 'required|string|max:25';
    }

    $validated = $request->validate($rules);

    $checkIn = Carbon::parse($validated['check_in']);
    $checkOut = Carbon::parse($validated['check_out']);

    $dewasa = (int) $validated['dewasa'];
    $anak = (int) ($validated['anak'] ?? 0);
    $quantity = (int) $validated['quantity'];

    $totalGuests = $dewasa + $anak;
    $totalNights = (int) $checkIn->diffInDays($checkOut);

    $voucherId = $validated['voucher_id'] ?? null;

    try {
        $bookingCode = DB::transaction(function () use (
            $validated,
            $userId,
            $checkIn,
            $checkOut,
            $totalGuests,
            $totalNights,
            $quantity,
            $voucherId
        ) {

            // Kunci kamar selama proses booking.
            $room = DB::table('rooms')
                ->where('id', $validated['room_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$room) {
                throw new \DomainException(
                    'Kamar tidak ditemukan atau tidak aktif.'
                );
            }

            // Periksa kapasitas.
            $capacity = (
                (int) $room->capacity +
                (int) $room->max_extra_guests
            ) * $quantity;

            if ($totalGuests > $capacity) {
                throw new \DomainException(
                    'Jumlah tamu melebihi kapasitas kamar.'
                );
            }

            // Periksa ketersediaan kamar.
            $bookedUnits = DB::table('booking_details')
                ->join(
                    'bookings',
                    'bookings.id',
                    '=',
                    'booking_details.booking_id'
                )
                ->where('booking_details.room_id', $room->id)
                ->whereIn('bookings.status', [
                    'pending',
                    'confirmed',
                    'checked_in'
                ])
                ->where(function ($query) {
                    $query->where('bookings.status', '!=', 'pending')
                        ->orWhereNull('bookings.expires_at')
                        ->orWhere('bookings.expires_at', '>', now());
                })
                ->where('bookings.check_in', '<', $checkOut->toDateString())
                ->where('bookings.check_out', '>', $checkIn->toDateString())
                ->sum('booking_details.quantity');

            $availableUnits =
                (int) $room->total_units - (int) $bookedUnits;

            if ($quantity > $availableUnits) {
                throw new \DomainException(
                    'Jumlah kamar yang tersedia tidak mencukupi.'
                );
            }

            // Hitung harga berdasarkan musim.
            $subtotalPerUnit = 0;

            for (
                $date = $checkIn->copy();
                $date->lt($checkOut);
                $date->addDay()
            ) {
                $seasonalPrice = DB::table('room_seasonal_prices')
                    ->where('room_id', $room->id)
                    ->where('status', 'active')
                    ->whereDate('start_date', '<=', $date->toDateString())
                    ->whereDate('end_date', '>=', $date->toDateString())
                    ->orderByDesc('start_date')
                    ->first();

                $price = $seasonalPrice
                    ? (float) $seasonalPrice->price_per_night
                    : (float) $room->price_per_night;

                $subtotalPerUnit += $price;
            }

            $subtotal = $subtotalPerUnit * $quantity;

            $averagePrice = round(
                $subtotalPerUnit / $totalNights,
                2
            );

            // =================================
            // VOUCHER
            // =================================

            $voucher = null;
            $voucherCode = null;
            $discountAmount = 0;

            if ($voucherId) {
                $voucher = DB::table('vouchers')
                    ->where('id', $voucherId)
                    ->lockForUpdate()
                    ->first();

                if (!$voucher || $voucher->status !== 'active') {
                    throw new \DomainException(
                        'Voucher tidak tersedia.'
                    );
                }

                if (
                    Carbon::parse($voucher->start_date)->gt(now()) ||
                    Carbon::parse($voucher->end_date)->lt(now())
                ) {
                    throw new \DomainException(
                        'Voucher sudah tidak berlaku.'
                    );
                }

                if ($subtotal < (float) $voucher->min_booking_amount) {
                    throw new \DomainException(
                        'Minimal transaksi belum memenuhi syarat voucher.'
                    );
                }

                if (
                    $voucher->usage_limit !== null &&
                    $voucher->used_count >= $voucher->usage_limit
                ) {
                    throw new \DomainException(
                        'Kuota voucher sudah habis.'
                    );
                }

                // Batas penggunaan per akun hanya dapat
                // diperiksa untuk customer yang login.
                if ($userId && $voucher->usage_per_user !== null) {
                    $userUsage = DB::table('voucher_redemptions')
                        ->where('voucher_id', $voucher->id)
                        ->where('user_id', $userId)
                        ->count();

                    if ($userUsage >= $voucher->usage_per_user) {
                        throw new \DomainException(
                            'Batas penggunaan voucher sudah tercapai.'
                        );
                    }
                }

                if ($voucher->discount_type === 'percentage') {
                    $discountAmount = $subtotal *
                        ((float) $voucher->discount_value / 100);

                    if ($voucher->max_discount !== null) {
                        $discountAmount = min(
                            $discountAmount,
                            (float) $voucher->max_discount
                        );
                    }
                } elseif ($voucher->discount_type === 'fixed') {
                    $discountAmount = (float) $voucher->discount_value;
                }

                $discountAmount = round(
                    min($discountAmount, $subtotal),
                    2
                );

                $voucherCode = $voucher->code;
            }

            $totalAmount = max(
                0,
                round($subtotal - $discountAmount, 2)
            );

            // Buat kode booking unik.
            do {
                $code = 'ARV-' . now()->format('Ymd') . '-'
                    . strtoupper(Str::random(8));

            } while (
                DB::table('bookings')
                    ->where('booking_code', $code)
                    ->exists()
            );

            // Simpan booking.
            $bookingId = DB::table('bookings')->insertGetId([
                'user_id' => $userId,

                'guest_name' => $validated['guest_name'] ?? null,
                'guest_email' => $validated['guest_email'] ?? null,
                'guest_phone' => $validated['guest_phone'] ?? null,

                'booking_code' => $code,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'total_guests' => $totalGuests,
                'total_nights' => $totalNights,

                'subtotal_amount' => $subtotal,
                'voucher_id' => $voucher ? $voucher->id : null,
                'voucher_code' => $voucherCode,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,

                'status' => 'pending',
                'notes' => null,
                'expires_at' => now()->addMinutes(30),

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Simpan detail booking.
            DB::table('booking_details')->insert([
                'booking_id' => $bookingId,
                'room_id' => $room->id,
                'room_name' => $room->name,
                'quantity' => $quantity,
                'price_per_night' => $averagePrice,
                'total_nights' => $totalNights,
                'subtotal' => $subtotal,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $code;

        }, 3);

        // Simpan kode booking ke session untuk akses tamu.
        if (!$userId) {
            session(['guest_booking_code' => $bookingCode]);
        }

        return redirect()
            ->route('payment.create', $bookingCode)
            ->with('success', 'Booking berhasil dibuat. Silakan pilih metode pembayaran.');

    } catch (\DomainException $e) {
        return back()
            ->withInput()
            ->with('error', $e->getMessage());

    } catch (\Throwable $e) {
        report($e);

        return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat membuat booking.');
    }
}
    /**
 * Menampilkan detail booking.
 */

public function detail($bookingCode)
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

    $booking = $query->first();

    if (!$booking) {
        abort(404);
    }

    $bookingDetails = DB::table('booking_details')
        ->where('booking_id', $booking->id)
        ->get();

    return view('booking.detail', [
        'title' => 'Detail Booking - Arum Bromo Villas',
        'user' => $userId ? User::find($userId) : null,
        'booking' => $booking,
        'bookingDetails' => $bookingDetails,
        'checkIn' => Carbon::parse($booking->check_in),
        'checkOut' => Carbon::parse($booking->check_out),
    ]);
}
}