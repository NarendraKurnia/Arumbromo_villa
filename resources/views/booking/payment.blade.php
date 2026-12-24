
@include('layout.head')
@include('layout.header')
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

                <li class="flex items-center gap-2 text-white/50">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full border border-white/30">2</span>
                    {{ __('Konfirmasi') }}
                </li>

                <li class="h-px w-6 bg-white/20"></li>

                <li class="flex items-center gap-2 text-white">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-red">3</span>
                    {{ __('Pembayaran') }}
                </li>
            </ol>
        </div>
    </section>
<section class="min-h-screen bg-gray-50 pt-32 pb-16">
    <div class="max-w-5xl mx-auto px-4">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ __('Pembayaran Pemesanan') }}
            </h1>

            <p class="text-gray-500 mt-2">
                {{ __('Silakan pilih metode pembayaran untuk menyelesaikan pemesanan Anda.') }}
            </p>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-100 text-green-700 p-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-lg bg-red-100 text-red-700 p-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 text-red-700 p-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-6">

                {{-- PILIH METODE PEMBAYARAN --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">

                    <h2 class="text-xl font-bold mb-5">
                        {{ __('Pilih Metode Pembayaran') }}
                    </h2>

                    <form action="{{ route('payment.method', $booking->booking_code) }}"
                          method="POST">

                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            @forelse($paymentMethods as $method)

                                <label class="border rounded-xl p-4 flex items-center gap-3 cursor-pointer hover:border-amber-600">

                                    <input
                                        type="radio"
                                        name="payment_method_id"
                                        value="{{ $method->id }}"
                                        required
                                        {{ $payment && $payment->payment_method_id == $method->id ? 'checked' : '' }}
                                    >

                                    <div>
                                        <p class="font-bold text-gray-900">
                                            {{ $method->name }}
                                        </p>

                                        <p class="text-sm text-gray-500">
                                            {{ $method->bank_name ?? __('Pembayaran Digital') }}
                                        </p>
                                    </div>

                                </label>

                            @empty

                                <p class="text-red-600">
                                    Belum ada metode pembayaran yang tersedia.
                                </p>

                            @endforelse

                        </div>

                        @if($paymentMethods->count())
                            <button type="submit"
                                class="mt-6 w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold rounded-xl py-3">
                                {{ __('Gunakan Metode Pembayaran') }}
                            </button>
                        @endif

                    </form>
                </div>

                {{-- INFORMASI PEMBAYARAN --}}
                @if($selectedMethod && $payment)

                    <div class="bg-white rounded-2xl shadow-sm p-6">

                        <h2 class="text-xl font-bold mb-5">
                            {{ __('Informasi Pembayaran') }}
                        </h2>

                        <div class="space-y-4">

                            {{-- METODE PEMBAYARAN --}}
                            <div>
                                <p class="text-sm text-gray-500">
                                    {{ __('Metode Pembayaran') }}
                                </p>

                                <p class="font-bold text-lg">
                                    {{ $selectedMethod->name }}
                                </p>
                            </div>

                            {{-- NAMA BANK --}}
                            @if($selectedMethod->bank_name)
                                <div>
                                    <p class="text-sm text-gray-500">
                                        {{ __('Nama Bank') }}
                                    </p>

                                    <p class="font-semibold">
                                        {{ $selectedMethod->bank_name }}
                                    </p>
                                </div>
                            @endif

                            {{-- NOMOR REKENING --}}
                            @if($selectedMethod->account_number)
                                <div>
                                    <p class="text-sm text-gray-500">
                                        {{ __('Nomor Rekening / Akun') }}
                                    </p>

                                    <div class="flex items-center justify-between gap-3">

                                        <p class="font-bold text-xl tracking-wide">
                                            {{ $selectedMethod->account_number }}
                                        </p>

                                        <button type="button"
                                            onclick="navigator.clipboard.writeText(@js($selectedMethod->account_number))"
                                            class="text-amber-700 font-semibold text-sm">
                                            {{ __('Salin') }}
                                        </button>

                                    </div>
                                </div>
                            @endif

                            {{-- NAMA PEMILIK --}}
                            @if($selectedMethod->account_name)
                                <div>
                                    <p class="text-sm text-gray-500">
                                        {{ __('Atas Nama') }}
                                    </p>

                                    <p class="font-semibold">
                                        {{ $selectedMethod->account_name }}
                                    </p>
                                </div>
                            @endif

                            {{-- QR CODE --}}
                            @if($selectedMethod->qr_image)
                                <div>
                                    <p class="text-sm text-gray-500 mb-3">
                                        {{ __('Scan QR Code') }}
                                    </p>

                                    <img
                                        src="{{ asset('storage/' . $selectedMethod->qr_image) }}"
                                        alt="QR Pembayaran"
                                        class="w-64 rounded-xl border"
                                    >
                                </div>
                            @endif

                            {{-- INSTRUKSI --}}
                            @if($selectedMethod->instructions)
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <p class="font-semibold mb-2">
                                        {{ __('Instruksi Pembayaran') }}
                                    </p>

                                    <div class="text-sm text-gray-600 whitespace-pre-line">
                                        {{ __($selectedMethod->instructions) }}
                                    </div>
                                </div>
                            @endif

                            {{-- TOTAL PEMBAYARAN --}}
                            <div class="bg-amber-50 rounded-xl p-5">
                                <p class="text-sm text-amber-800">
                                    {{ __('Nominal yang harus dibayar') }}
                                </p>

                                <p class="text-3xl font-bold text-amber-800">
                                    Rp{{ number_format($booking->total_amount, 0, ',', '.') }}
                                </p>
                            </div>

                        </div>

                        {{-- STATUS BUKTI PEMBAYARAN --}}
                        @if($payment->proof_image)

                            <div class="mt-6 bg-green-50 text-green-700 p-4 rounded-xl">

                                <div class="flex items-center gap-2 font-semibold">
                                    <i class="fas fa-check-circle"></i>
                                    {{ __('Bukti pembayaran berhasil diunggah') }}
                                </div>

                                <p class="text-sm mt-2">
                                    {{ __('Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.') }}
                                </p>

                                <img
                                    src="{{ asset('storage/' . $payment->proof_image) }}"
                                    alt="Bukti Pembayaran"
                                    class="mt-4 max-w-xs rounded-lg"
                                >

                            </div>

                            {{-- TOMBOL KONFIRMASI WHATSAPP --}}
                            <div class="mt-6">

                                <a href="{{ route('payment.whatsapp', $booking->booking_code) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-4 transition">

                                    <i class="fab fa-whatsapp text-2xl"></i>

                                    {{ __('Konfirmasi Pesanan via WhatsApp') }}

                                </a>

                                <p class="mt-3 text-center text-sm text-gray-500">
                                    {{ __('Klik tombol untuk mengirim konfirmasi pesanan kepada admin Arum Bromo Villas.') }}
                                </p>

                            </div>

                        @else

                            {{-- FORM UPLOAD BUKTI --}}
                            <form
                                action="{{ route('payment.proof', $booking->booking_code) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="mt-6"
                            >

                                @csrf

                                <label class="block font-semibold mb-2">
                                    {{ __('Upload Bukti Pembayaran') }}
                                </label>

                                <input
                                    type="file"
                                    name="proof_image"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    class="w-full border rounded-xl p-3"
                                >

                                <p class="text-xs text-gray-500 mt-2">
                                    {{ __('Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.') }}
                                </p>

                                <button type="submit"
                                    class="mt-5 w-full bg-green-700 hover:bg-green-800 text-white font-semibold rounded-xl py-3 transition">

                                    <i class="fas fa-upload mr-2"></i>
                                    {{ __('Kirim Bukti Pembayaran') }}

                                </button>

                            </form>

                        @endif

                    </div>

                @endif

            </div>

            {{-- RINGKASAN BOOKING --}}
            <div>
                <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-28">

                    <h2 class="text-xl font-bold mb-5">
                        {{ __('Ringkasan Pemesanan') }}
                    </h2>

                    <div class="space-y-4 text-sm">

                        <div>
                            <p class="text-gray-500">
                                {{ __('Kode Booking') }}
                            </p>

                            <p class="font-bold">
                                {{ $booking->booking_code }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">
                                {{ __('Check In') }}
                            </p>

                            <p class="font-semibold">
                                {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">
                                {{ __('Check Out') }}
                            </p>

                            <p class="font-semibold">
                                {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">
                                {{ __('Jumlah Tamu') }}
                            </p>

                            <p class="font-semibold">
                                {{ $booking->total_guests }} {{ __('Orang') }}
                            </p>
                        </div>

                        <div class="border-t pt-4">
                            <p class="text-gray-500">
                                {{ __('Total Pembayaran') }}
                            </p>

                            <p class="text-2xl font-bold text-amber-700">
                                Rp{{ number_format($booking->total_amount, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@include('layout.footer')
