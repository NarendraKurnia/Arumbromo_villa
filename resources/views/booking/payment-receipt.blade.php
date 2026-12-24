
@include('layout.head')
@include('layout.header')
{{-- ===================== HERO ===================== --}}
    <section class="bg-brand-black px-5 py-12 text-white sm:py-24">
        <div class="mx-auto max-w-7xl">

            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/60 mt-8">
                Arum Bromo Villas
            </p>

            <h1 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl">
                {{ __('Pembayaran Berhasil') }}
            </h1>

        </div>
    </section>
<section class="min-h-screen bg-gray-50 pt-16 pb-16">
    <div class="max-w-3xl mx-auto px-4">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl bg-green-100 p-4 text-green-700">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- HEADER STRUK --}}
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <div class="bg-green-700 px-6 py-10 text-center text-white">

                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white/20">
                    <i class="fas fa-check text-4xl"></i>
                </div>

                <h1 class="text-2xl md:text-3xl font-bold">
                    {{ __('Bukti Pembayaran Berhasil Dikirim') }}
                </h1>

                <p class="mt-3 text-sm text-green-100">
                    {{ __('Terima kasih telah melakukan pemesanan di Arum Bromo Villas.') }}
                </p>

            </div>

            {{-- KONFIRMASI PESANAN WHATSAPP --}}
            <div class="m-6 rounded-2xl border border-green-200 bg-green-50 p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            {{ __('Konfirmasi Pesanan Anda') }}
                        </h2>

                        <p class="mt-1 text-sm leading-relaxed text-gray-600">
                            {{ __('Bukti pembayaran berhasil diunggah. Silakan konfirmasi pesanan Anda kepada admin melalui WhatsApp agar pembayaran dapat segera diperiksa.') }}
                        </p>
                    </div>

                    <a href="{{ route('payment.whatsapp', $booking->booking_code) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-700">

                        <i class="fab fa-whatsapp text-xl"></i>
                        {{ __('Konfirmasi via WhatsApp') }}

                    </a>
                </div>
            </div>

            <div class="p-6 md:p-8">

                {{-- KODE BOOKING --}}
                <div class="text-center border-b border-dashed pb-6">

                    <p class="text-sm text-gray-500">
                        {{ __('Kode Booking') }}
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-gray-900">
                        {{ $booking->booking_code }}
                    </h2>

                    <span class="inline-block mt-3 rounded-full bg-yellow-100 px-4 py-2 text-xs font-semibold text-yellow-800">
                        {{ __('MENUNGGU VERIFIKASI ADMIN') }}
                    </span>

                </div>

                {{-- INFORMASI PEMESANAN --}}
                <div class="py-6 border-b border-dashed">

                    <h3 class="font-bold text-gray-900 mb-4">
                        {{ __('Informasi Pemesanan') }}
                    </h3>

                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">{{ __('Check In') }}</span>
                            <span class="font-semibold text-right">
                                {{ \Carbon\Carbon::parse($booking->check_in)->locale(app()->getLocale())->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">{{ __('Check Out') }}</span>
                            <span class="font-semibold text-right">
                                {{ \Carbon\Carbon::parse($booking->check_out)->locale(app()->getLocale())->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">{{ __('Jumlah Tamu') }}</span>
                            <span class="font-semibold">
                                {{ $booking->total_guests }} {{ __('Orang') }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">{{ __('Total Malam') }}</span>
                            <span class="font-semibold">
                                {{ $booking->total_nights }} {{ __('Malam') }}
                            </span>
                        </div>

                    </div>

                </div>

                {{-- INFORMASI PEMBAYARAN --}}
                <div class="py-6 border-b border-dashed">

                    <h3 class="font-bold text-gray-900 mb-4">
                        {{ __('Informasi Pembayaran') }}
                    </h3>

                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">{{ __('Kode Pembayaran') }}</span>
                            <span class="font-semibold text-right">
                                {{ $payment->payment_code }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">{{ __('Metode Pembayaran') }}</span>
                            <span class="font-semibold text-right">
                                {{ $selectedMethod->name ?? '-' }}
                            </span>
                        </div>

                        @if($selectedMethod && $selectedMethod->bank_name)
                            <div class="flex justify-between gap-4">
                                <span class="text-gray-500">{{ __('Bank') }}</span>
                                <span class="font-semibold text-right">
                                    {{ $selectedMethod->bank_name }}
                                </span>
                            </div>
                        @endif

                        @if($selectedMethod && $selectedMethod->account_number)
                            <div class="flex justify-between gap-4">
                                <span class="text-gray-500">{{ __('Nomor Rekening / Akun') }}</span>
                                <span class="font-semibold text-right">
                                    {{ $selectedMethod->account_number }}
                                </span>
                            </div>
                        @endif

                    </div>

                </div>

                {{-- TOTAL PEMBAYARAN --}}
                <div class="py-6">

                    <div class="rounded-xl bg-amber-50 p-5">

                        <p class="text-sm text-amber-800">
                            {{ __('Total Pembayaran') }}
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-amber-800">
                            Rp{{ number_format($payment->amount, 0, ',', '.') }}
                        </h2>

                    </div>

                </div>

                {{-- BUKTI TRANSFER --}}
                <div class="border-t border-dashed pt-6">

                    <h3 class="font-bold text-gray-900 mb-4">
                        {{ __('Bukti Pembayaran yang Diunggah') }}
                    </h3>

                    <img
                        src="{{ asset('storage/' . $payment->proof_image) }}"
                        alt="{{ __('Bukti Pembayaran') }}"
                        class="w-full max-w-md mx-auto rounded-xl border"
                    >

                    <p class="mt-3 text-center text-xs text-gray-500">
                        {{ __('Bukti pembayaran berhasil disimpan dan menunggu pemeriksaan admin.') }}
                    </p>

                </div>

                {{-- KEMBALI KE BERANDA --}}
                <div class="mt-8 space-y-3">

                    <a href="{{ url('/') }}"
                       class="flex w-full items-center justify-center rounded-xl border border-gray-300 px-5 py-3 font-semibold text-gray-700 transition hover:bg-gray-50">

                        {{ __('Kembali ke Beranda') }}

                    </a>

                </div>

                <p class="mt-6 text-center text-xs leading-relaxed text-gray-400">
                    {{ __('Pembayaran Anda akan diperiksa oleh admin Arum Bromo Villas. Status pemesanan akan diperbarui setelah pembayaran diverifikasi.') }}
                </p>

            </div>

        </div>

    </div>
</section>

@include('layout.footer')
