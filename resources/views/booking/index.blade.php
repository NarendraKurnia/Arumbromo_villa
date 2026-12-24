
@include('layout.head')
@include('layout.header')

@php
    use Carbon\Carbon;

    $rp = fn ($value) => 'Rp' . number_format((float) $value, 0, ',', '.');

    /* ---------- Gambar kamar ---------- */
    $primaryImage = $room->images->firstWhere('is_primary', 1) ?? $room->images->first();
    $imageUrl = $primaryImage
        ? asset('umum/images/' . $primaryImage->image)
        : asset('umum/images/icon-bromo2.jpg');

    /* ---------- Tanggal & tamu ---------- */
    $checkInDate  = Carbon::parse($check_in)->startOfDay()->locale(app()->getLocale());
    $checkOutDate = Carbon::parse($check_out)->startOfDay()->locale(app()->getLocale());
    $totalNights  = max(0, (int) $checkInDate->diffInDays($checkOutDate));

    $adults      = (int) $dewasa;
    $children    = (int) $anak;
    $totalGuests = $adults + $children;
    $quantity    = max(1, (int) old('quantity', 1));
    $maxCapacity = $room->capacity + ($room->max_extra_guests ?? 0);

    /* ---------- Harga per malam (termasuk high season) ---------- */
    $nightlyPrices = [];
    $perUnitTotal  = 0;
    $cursor        = $checkInDate->copy();

    while ($cursor->lt($checkOutDate)) {
        $date = $cursor->toDateString();

        $season = $room->seasonalPrices->first(function ($item) use ($date) {
            return $date >= Carbon::parse($item->start_date)->toDateString()
                && $date <= Carbon::parse($item->end_date)->toDateString();
        });

        $price = (float) ($season ? $season->price_per_night : $room->price_per_night);

        $nightlyPrices[] = [
            'label'  => $cursor->locale(app()->getLocale())->translatedFormat('D, d M Y'),
            'price'  => $price,
            'season' => $season?->season_name,
        ];

        $perUnitTotal += $price;
        $cursor->addDay();
    }

    $subtotal = $perUnitTotal * $quantity;
@endphp

<main class="min-h-screen bg-gray-50">

    {{-- ===================== HERO ===================== --}}
    <section class="bg-brand-black px-5 py-12 text-white sm:py-24">
        <div class="mx-auto max-w-7xl">

            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/60">
                Arum Bromo Villas
            </p>

            <h1 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl">
                {{ __('Konfirmasi Pemesanan') }}
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-7 text-white/70">
                {{ __('Periksa kembali detail pemesananmu sebelum melanjutkan ke pembayaran.') }}
            </p>

            {{-- Indikator langkah --}}
            <ol class="mt-8 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs font-medium">
                <li class="flex items-center gap-2 text-white/50">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full border border-white/30">1</span>
                    {{ __('Pilih Kamar') }}
                </li>

                <li class="h-px w-6 bg-white/20"></li>

                <li class="flex items-center gap-2 text-white">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-red">2</span>
                    {{ __('Konfirmasi') }}
                </li>

                <li class="h-px w-6 bg-white/20"></li>

                <li class="flex items-center gap-2 text-white/50">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full border border-white/30">3</span>
                    {{ __('Pembayaran') }}
                </li>
            </ol>
        </div>
    </section>


    <section class="mx-auto max-w-7xl px-5 py-10 sm:py-14">

        {{-- ===================== NOTIFIKASI ===================== --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4">
                <p class="font-semibold text-red-700">
                    {{ __('Terdapat kesalahan pada pengisian formulir.') }}
                </p>

                <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ __($error) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
            @csrf

            {{-- Data yang sudah ditentukan di halaman sebelumnya --}}
            <input type="hidden" name="room_id" value="{{ $room->id }}">
            <input type="hidden" name="check_in" value="{{ old('check_in', $check_in) }}">
            <input type="hidden" name="check_out" value="{{ old('check_out', $check_out) }}">
            <input type="hidden" name="dewasa" value="{{ old('dewasa', $dewasa) }}">
            <input type="hidden" name="anak" value="{{ old('anak', $anak) }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-3">

                {{-- ===================== KOLOM KIRI ===================== --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- ---------- Kamar ---------- --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                        <div class="flex flex-col sm:flex-row">

                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $room->name }}"
                                class="h-56 w-full object-cover sm:h-auto sm:w-64"
                            >

                            <div class="flex-1 p-5 sm:p-7">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-red">
                                    {{ __('Kamar yang dipilih') }}
                                </p>

                                <h2 class="mt-2 font-heading text-2xl font-semibold text-brand-black">
                                    {{ __($room->name) }}
                                </h2>

                                <p class="mt-3 text-sm leading-6 text-gray-500">
                                    {{ $room->description
                                        ? __($room->description)
                                        : __('Kamar nyaman untuk menemani pengalaman menginap Anda.') }}
                                </p>

                                <div class="mt-5 flex flex-wrap gap-2 text-xs text-gray-600">
                                    <span class="rounded-full bg-gray-100 px-3 py-1.5">
                                        {{ $room->capacity }} {{ __('tamu') }}
                                    </span>

                                    <span class="rounded-full bg-gray-100 px-3 py-1.5">
                                        {{ $room->room_size ?: '-' }}
                                    </span>

                                    <span class="rounded-full bg-gray-100 px-3 py-1.5">
                                        {{ $room->total_units }} {{ __('unit tersedia') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- ---------- Detail menginap ---------- --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-7">

                        <div class="mb-6 flex items-start justify-between gap-4">
                            <div>
                                <h2 class="font-heading text-xl font-semibold text-brand-black">
                                    {{ __('Detail Menginap') }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ __('Ditentukan pada halaman sebelumnya.') }}
                                </p>
                            </div>

                            <a href="{{ route('room.detail', $room->slug) }}"
                               class="shrink-0 text-xs font-semibold uppercase tracking-wider text-brand-red transition hover:underline">
                                {{ __('Ubah') }}
                            </a>
                        </div>

                        <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                            <div class="rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">{{ __('Check-in') }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $checkInDate->translatedFormat('d M Y') }}
                                </dd>
                            </div>

                            <div class="rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">{{ __('Check-out') }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $checkOutDate->translatedFormat('d M Y') }}
                                </dd>
                            </div>

                            <div class="rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">{{ __('Durasi') }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $totalNights > 0 ? $totalNights . ' ' . __('malam') : __('Periksa tanggal') }}
                                </dd>
                            </div>

                            <div class="rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">{{ __('Jumlah kamar') }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $quantity }} {{ __('unit') }}
                                </dd>
                            </div>

                            <div class="rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">{{ __('Dewasa') }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $adults }} {{ __('orang') }}
                                </dd>
                            </div>

                            <div class="rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">{{ __('Anak-anak') }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $children }} {{ __('orang') }}
                                </dd>
                            </div>

                            <div class="col-span-2 rounded-xl bg-gray-50 p-4">
                                <dt class="text-xs text-gray-500">
                                    {{ __('Kapasitas maksimal per unit') }}
                                </dt>

                                <dd class="mt-1 text-sm font-semibold text-brand-black">
                                    {{ $maxCapacity }} {{ __('orang') }}

                                    <span class="font-normal text-gray-500">
                                        ({{ $room->capacity }} {{ __('utama') }} +
                                        {{ $room->max_extra_guests ?? 0 }} {{ __('tambahan') }})
                                    </span>
                                </dd>
                            </div>
                        </dl>

                        @if ($totalGuests > $maxCapacity * $quantity)
                            <p class="mt-4 rounded-lg bg-orange-50 px-4 py-3 text-xs text-orange-700">
                                {{ __('Jumlah tamu melebihi kapasitas maksimal kamar yang dipesan.') }}
                            </p>
                        @endif
                    </div>


                    {{-- ---------- Voucher ---------- --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-7">

                        <div class="mb-6">
                            <h2 class="font-heading text-xl font-semibold text-brand-black">
                                {{ __('Voucher & Promo') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ __('Pilih satu voucher untuk mendapatkan potongan harga.') }}
                            </p>
                        </div>

                        <div class="space-y-3">

                            {{-- Tanpa voucher --}}
                            <label class="relative block cursor-pointer">
                                <input
                                    type="radio"
                                    name="voucher_id"
                                    value=""
                                    class="peer sr-only"
                                    @checked(! old('voucher_id'))
                                >

                                <div class="rounded-xl border border-gray-200 p-4 pr-12 transition hover:border-gray-300 peer-checked:border-brand-red peer-checked:bg-red-50/40 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-red">
                                    <p class="text-sm font-semibold text-brand-black">
                                        {{ __('Tanpa Voucher') }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ __('Lanjutkan pemesanan tanpa potongan.') }}
                                    </p>
                                </div>

                                <span class="pointer-events-none absolute right-4 top-4 h-5 w-5 rounded-full border-2 border-gray-300 bg-white transition peer-checked:border-[6px] peer-checked:border-brand-red"></span>
                            </label>

                            @forelse ($vouchers as $voucher)
                                @php
                                    $now        = now();
                                    $minAmount  = (float) ($voucher->min_booking_amount ?? 0);
                                    $userUsage  = (int) ($voucher->user_usage_count ?? 0);
                                    $usageLimit = $voucher->usage_per_user;

                                    $alreadyUsed = $usageLimit !== null && $userUsage >= $usageLimit;
                                    $notStarted  = $now->lt($voucher->start_date);
                                    $expired     = $now->gt($voucher->end_date);
                                    $belowMin    = $subtotal < $minAmount;

                                    $disabled = $alreadyUsed || $notStarted || $expired || $belowMin;

                                    $statusText = match (true) {
                                        $alreadyUsed => ['Batas penggunaan voucher sudah tercapai.', 'text-red-600'],
                                        $expired     => ['Voucher sudah kedaluwarsa.', 'text-red-600'],
                                        $notStarted  => ['Voucher belum mulai berlaku.', 'text-orange-600'],
                                        $belowMin    => ['Minimal transaksi ' . $rp($minAmount) . ' belum terpenuhi.', 'text-red-600'],
                                        default      => null,
                                    };
                                @endphp

                                <label class="relative block {{ $disabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                                    <input
                                        type="radio"
                                        name="voucher_id"
                                        value="{{ $voucher->id }}"
                                        class="peer sr-only"
                                        data-type="{{ $voucher->discount_type }}"
                                        data-value="{{ $voucher->discount_value }}"
                                        data-max="{{ $voucher->max_discount ?? '' }}"
                                        data-name="{{ $voucher->name }}"
                                        @checked((string) old('voucher_id') === (string) $voucher->id && ! $disabled)
                                        @disabled($disabled)
                                    >

                                    <div class="rounded-xl border border-gray-200 p-4 pr-12 transition hover:border-gray-300 peer-checked:border-brand-red peer-checked:bg-red-50/40 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-red peer-disabled:opacity-60 peer-disabled:hover:border-gray-200">

                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <div>
                                                <h3 class="font-semibold text-brand-black">
                                                    {{ __($voucher->name) }}
                                                </h3>

                                                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-brand-red">
                                                    {{ $voucher->code }}
                                                </p>
                                            </div>

                                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-brand-red">
                                                @if ($voucher->discount_type === 'percentage')
                                                    {{ number_format($voucher->discount_value, 0, ',', '.') }}% OFF
                                                @else
                                                    {{ $rp($voucher->discount_value) }} OFF
                                                @endif
                                            </span>
                                        </div>

                                        @if ($voucher->description)
                                            <p class="mt-3 text-sm leading-6 text-gray-500">
                                                {{ __($voucher->description) }}
                                            </p>
                                        @endif

                                        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-1 border-t border-dashed border-gray-200 pt-3 text-xs text-gray-500">
                                            <span>
                                                {{ __('Min. transaksi') }}
                                                <strong class="text-gray-700">
                                                    {{ $rp($minAmount) }}
                                                </strong>
                                            </span>

                                            @if ($voucher->discount_type === 'percentage' && $voucher->max_discount)
                                                <span>
                                                    {{ __('Maks. potongan') }}
                                                    <strong class="text-gray-700">
                                                        {{ $rp($voucher->max_discount) }}
                                                    </strong>
                                                </span>
                                            @endif

                                            <span>
                                                {{ __('Berlaku s/d') }}
                                                <strong class="text-gray-700">
                                                    {{ Carbon::parse($voucher->end_date)->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}
                                                </strong>
                                            </span>
                                        </div>

                                        @if ($statusText)
                                            <p class="mt-3 text-xs font-semibold {{ $statusText[1] }}">
                                                {{ __($statusText[0]) }}
                                            </p>
                                        @endif
                                    </div>

                                    <span class="pointer-events-none absolute right-4 top-4 h-5 w-5 rounded-full border-2 border-gray-300 bg-white transition peer-checked:border-[6px] peer-checked:border-brand-red"></span>
                                </label>

                            @empty
                                <div class="rounded-xl bg-gray-50 p-5 text-center text-sm text-gray-500">
                                    {{ __('Saat ini belum tersedia voucher.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>


                {{-- ===================== RINGKASAN ===================== --}}
                <aside class="lg:col-span-1">
                    <div class="sticky top-24 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">

                        <h2 class="font-heading text-xl font-semibold text-brand-black">
                            {{ __('Ringkasan Pemesanan') }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ __($room->name) }}
                        </p>

                        {{-- Tanggal --}}
                        <div class="mt-6 grid grid-cols-2 divide-x divide-gray-200 rounded-xl border border-gray-200 text-sm">
                            <div class="p-4">
                                <p class="text-xs text-gray-500">{{ __('Check-in') }}</p>
                                <p class="mt-1 font-semibold text-brand-black">
                                    {{ $checkInDate->translatedFormat('d M Y') }}
                                </p>
                            </div>

                            <div class="p-4">
                                <p class="text-xs text-gray-500">{{ __('Check-out') }}</p>
                                <p class="mt-1 font-semibold text-brand-black">
                                    {{ $checkOutDate->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">{{ __('Durasi') }}</dt>
                                <dd class="font-medium text-brand-black">
                                    {{ $totalNights }} {{ __('malam') }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">{{ __('Tamu') }}</dt>
                                <dd class="font-medium text-brand-black">
                                    {{ $totalGuests }} {{ __('orang') }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">{{ __('Kamar') }}</dt>
                                <dd class="font-medium text-brand-black">
                                    {{ $quantity }} {{ __('unit') }}
                                </dd>
                            </div>
                        </dl>

                        {{-- Rincian harga per malam --}}
                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h3 class="mb-4 text-sm font-semibold text-brand-black">
                                {{ __('Rincian Harga') }}
                            </h3>

                            <ul class="max-h-56 space-y-3 overflow-y-auto pr-1">
                                @forelse ($nightlyPrices as $night)
                                @empty
                                    <li class="text-sm text-gray-500">
                                        {{ __('Periksa kembali tanggal menginap.') }}
                                    </li>
                                @endforelse
                            </ul>

                            <div class="mt-5 space-y-3 border-t border-gray-200 pt-5 text-sm">

                                @if ($quantity > 1)
                                    <div class="flex justify-between gap-4">
                                        <span class="text-gray-500">
                                            {{ $rp($perUnitTotal) }} × {{ $quantity }} {{ __('unit') }}
                                        </span>
                                    </div>
                                @endif

                                <div class="flex justify-between gap-4">
                                    <span class="text-gray-500">{{ __('Subtotal') }}</span>
                                    <span class="font-medium text-brand-black">
                                        {{ $rp($subtotal) }}
                                    </span>
                                </div>

                                <div id="discountRow" class="hidden justify-between gap-4">
                                    <div>
                                        <span class="text-gray-500">
                                            {{ __('Diskon voucher') }}
                                        </span>
                                        <p id="voucherName" class="mt-0.5 text-xs text-green-600"></p>
                                    </div>

                                    <span id="voucherDiscount" class="font-medium text-green-600"></span>
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-4 border-t border-gray-200 pt-5">
                                <span class="font-semibold text-brand-black">
                                    {{ __('Total Pembayaran') }}
                                </span>

                                <span id="finalPrice" class="text-xl font-bold text-brand-red">
                                    {{ $rp($subtotal) }}
                                </span>
                            </div>

                            <p class="mt-3 text-xs leading-5 text-gray-400">
                                {{ __('Harga akhir dihitung ulang saat pemesanan berdasarkan tanggal, harga high season, dan ketersediaan kamar.') }}
                            </p>
                        </div>

                        <button
                            type="button"
                            id="openBookingModal"
                            @disabled($totalNights < 1)
                            class="mt-7 flex w-full items-center justify-center rounded-lg bg-brand-red px-6 py-4 text-sm font-semibold uppercase tracking-wider text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60">
                            {{ __('Lanjutkan Pemesanan') }}
                        </button>


                        <a href="{{ route('room.detail', $room->slug) }}"
                           class="mt-4 block text-center text-sm text-gray-500 transition hover:text-brand-red">
                            {{ __('Kembali ke Detail Kamar') }}
                        </a>

                        <p class="mt-6 text-center text-xs leading-5 text-gray-400">
                            {{ __('Dengan melanjutkan, kamu menyetujui ketentuan pemesanan Arum Bromo Villas.') }}
                        </p>
                    </div>
                </aside>

            </div>

{{-- ===================== MODAL PILIHAN BOOKING ===================== --}}
<div
    id="bookingModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center overflow-y-auto bg-black/60 px-4 py-8 backdrop-blur-sm"
    aria-hidden="true"
>
    <div
        class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-8"
        role="dialog"
        aria-modal="true"
        aria-labelledby="bookingModalTitle"
    >

        {{-- Tombol tutup --}}
        <button
            type="button"
            id="closeBookingModal"
            class="absolute right-5 top-5 flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200 hover:text-gray-800"
            aria-label="{{ __('Tutup') }}"
        >
            &times;
        </button>

        {{-- Header --}}
        <div class="pr-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-red">
                Arum Bromo Villas
            </p>

            <h2
                id="bookingModalTitle"
                class="mt-3 font-heading text-2xl font-semibold text-brand-black"
            >
                {{ __('Bagaimana Anda Ingin Melanjutkan?') }}
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-500">
                {{ __('Silakan login ke akun Anda atau lanjutkan pemesanan sebagai tamu.') }}
            </p>
        </div>

        {{-- Pilihan Login --}}
        <div class="mt-7">
            <a
                href="{{ url('/login') }}"
                class="flex w-full items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:border-brand-red hover:bg-red-50/40"
            >
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-50 text-brand-red">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5m5 5H3"/>
                    </svg>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-brand-black">
                        {{ __('Login ke Akun') }}
                    </span>
                    <span class="mt-1 block text-xs leading-5 text-gray-500">
                        {{ __('Masuk menggunakan akun yang sudah Anda miliki.') }}
                    </span>
                </span>

                <span class="text-xl text-gray-400">&rsaquo;</span>
            </a>
        </div>

        {{-- Pemisah --}}
        <div class="my-6 flex items-center gap-3">
            <div class="h-px flex-1 bg-gray-200"></div>
            <span class="text-xs font-medium uppercase tracking-wider text-gray-400">
                {{ __('Atau') }}
            </span>
            <div class="h-px flex-1 bg-gray-200"></div>
        </div>

        {{-- Pilihan Tamu --}}
        <div>
            <button
                type="button"
                id="showGuestForm"
                class="flex w-full items-center gap-4 rounded-xl border border-gray-200 p-4 text-left transition hover:border-brand-red hover:bg-red-50/40"
            >
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 01-8 0 4 4 0 018 0z"/>
                    </svg>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-brand-black">
                        {{ __('Lanjutkan sebagai Tamu') }}
                    </span>
                    <span class="mt-1 block text-xs leading-5 text-gray-500">
                        {{ __('Tidak perlu membuat akun. Cukup isi informasi kontak Anda.') }}
                    </span>
                </span>

                <span class="text-xl text-gray-400">&rsaquo;</span>
            </button>
        </div>

        {{-- Form Data Tamu --}}
        <div id="guestFormSection" class="mt-6 hidden border-t border-gray-200 pt-6">

            <h3 class="font-heading text-lg font-semibold text-brand-black">
                {{ __('Informasi Pemesan') }}
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                {{ __('Lengkapi informasi berikut untuk melanjutkan pemesanan.') }}
            </p>

            <div class="mt-5 space-y-4">

                {{-- Nama --}}
                <div>
                    <label for="guest_name" class="mb-2 block text-sm font-medium text-gray-700">
                        {{ __('Nama Lengkap') }}
                    </label>

                    <input
                        type="text"
                        name="guest_name"
                        id="guest_name"
                        value="{{ old('guest_name') }}"
                        placeholder="{{ __('Masukkan nama lengkap') }}"
                        autocomplete="name"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand-red focus:ring-2 focus:ring-red-100"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label for="guest_email" class="mb-2 block text-sm font-medium text-gray-700">
                        {{ __('Alamat Email') }}
                    </label>

                    <input
                        type="email"
                        name="guest_email"
                        id="guest_email"
                        value="{{ old('guest_email') }}"
                        placeholder="{{ __('Masukkan alamat email') }}"
                        autocomplete="email"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand-red focus:ring-2 focus:ring-red-100"
                    >
                </div>

                {{-- Nomor Handphone --}}
                <div>
                    <label for="guest_phone" class="mb-2 block text-sm font-medium text-gray-700">
                        {{ __('Nomor Handphone') }}
                    </label>

                    <input
                        type="tel"
                        name="guest_phone"
                        id="guest_phone"
                        value="{{ old('guest_phone') }}"
                        placeholder="{{ __('Contoh: 081234567890') }}"
                        autocomplete="tel"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand-red focus:ring-2 focus:ring-red-100"
                    >
                </div>

            </div>

            {{-- Tombol submit --}}
            <button
                type="submit"
                id="guestSubmitButton"
                class="mt-6 flex w-full items-center justify-center rounded-lg bg-brand-red px-6 py-4 text-sm font-semibold uppercase tracking-wider text-white transition hover:bg-red-700"
            >
                {{ __('Konfirmasi sebagai Tamu') }}
            </button>

            <button
                type="button"
                id="backToBookingOptions"
                class="mt-3 w-full py-2 text-sm font-medium text-gray-500 transition hover:text-brand-red"
            >
                {{ __('Kembali ke Pilihan') }}
            </button>
        </div>

        <p class="mt-6 text-center text-xs leading-5 text-gray-400">
            {{ __('Informasi Anda digunakan untuk keperluan pemesanan Arum Bromo Villas.') }}
        </p>

    </div>
</div>

        </form>
    </section>
</main>


<script>
(function () {
    const subtotal = @js((float) $subtotal);

    const form = document.getElementById('bookingForm');
    const radios = document.querySelectorAll('input[name="voucher_id"]');
    const discountRow = document.getElementById('discountRow');
    const discountText = document.getElementById('voucherDiscount');
    const voucherName = document.getElementById('voucherName');
    const finalPrice = document.getElementById('finalPrice');

    // Modal
    const modal = document.getElementById('bookingModal');
    const openModalButton = document.getElementById('openBookingModal');
    const closeModalButton = document.getElementById('closeBookingModal');
    const showGuestFormButton = document.getElementById('showGuestForm');
    const guestFormSection = document.getElementById('guestFormSection');
    const backButton = document.getElementById('backToBookingOptions');

    // Form tamu
    const guestName = document.getElementById('guest_name');
    const guestEmail = document.getElementById('guest_email');
    const guestPhone = document.getElementById('guest_phone');
    const guestSubmitButton = document.getElementById('guestSubmitButton');

    const processingText = @js(__('Memproses...'));

    const rupiah = (value) => 'Rp' + Math.round(value).toLocaleString('id-ID');

    // =========================
    // PERHITUNGAN VOUCHER
    // =========================
    function calculateDiscount(radio) {
        const value = parseFloat(radio.dataset.value) || 0;
        const max = radio.dataset.max !== ''
            ? parseFloat(radio.dataset.max)
            : null;

        let discount = radio.dataset.type === 'percentage'
            ? subtotal * value / 100
            : value;

        if (radio.dataset.type === 'percentage' && max !== null) {
            discount = Math.min(discount, max);
        }

        return Math.min(discount, subtotal);
    }

    function updateSummary() {
        const selected = Array.from(radios).find(
            radio => radio.checked && radio.value !== ''
        );

        const discount = selected ? calculateDiscount(selected) : 0;

        if (selected && discount > 0) {
            discountRow.classList.remove('hidden');
            discountRow.classList.add('flex');

            discountText.textContent = '-' + rupiah(discount);
            voucherName.textContent = selected.dataset.name;
        } else {
            discountRow.classList.add('hidden');
            discountRow.classList.remove('flex');
        }

        finalPrice.textContent = rupiah(subtotal - discount);
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updateSummary);
    });

    // =========================
    // MODAL BOOKING
    // =========================
    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');

        guestFormSection.classList.add('hidden');
        showGuestFormButton.classList.remove('hidden');
    }

    openModalButton.addEventListener('click', openModal);

    closeModalButton.addEventListener('click', closeModal);

    // Klik area gelap untuk menutup modal
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Tampilkan form tamu
    showGuestFormButton.addEventListener('click', function () {
        guestFormSection.classList.remove('hidden');
        showGuestFormButton.classList.add('hidden');

        guestName.focus();
    });

    // Kembali ke pilihan login atau tamu
    backButton.addEventListener('click', function () {
        guestFormSection.classList.add('hidden');
        showGuestFormButton.classList.remove('hidden');
    });

    // Tutup dengan tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    // =========================
    // SUBMIT BOOKING TAMU
    // =========================
    form.addEventListener('submit', function (event) {
        if (!guestName.value.trim() ||
            !guestEmail.value.trim() ||
            !guestPhone.value.trim()) {
            event.preventDefault();
            return;
        }

        guestSubmitButton.disabled = true;
        guestSubmitButton.textContent = processingText;
    });

    updateSummary();
})();
</script>


@include('layout.footer')
