
@include('layout.head')
@include('layout.header')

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
                                            {{ $method->bank_name ?? 'Pembayaran Digital' }}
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
                                        {{ $selectedMethod->instructions }}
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

                            {{-- KONFIRMASI WHATSAPP --}}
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

                        <div>
                            <p class="text-gray-500">
                                {{ __('Status Booking') }}
                            </p>

                            <span class="inline-block mt-1 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ strtoupper($booking->status) }}
                            </span>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@if(session('show_whatsapp_modal'))
    <dialog id="whatsappConfirmationModal"
        class="w-full max-w-md rounded-2xl p-0 shadow-2xl backdrop:bg-black/60">

        <div class="p-7 text-center">

            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-green-100">
                <i class="fas fa-check-circle text-3xl text-green-600"></i>
            </div>

            <h2 class="mb-3 text-xl font-bold text-gray-900">
                Bukti Pembayaran Berhasil Diunggah!
            </h2>

            <p class="mb-6 text-sm leading-relaxed text-gray-600">
                Bukti pembayaran Anda telah berhasil dikirim.
                Silakan lanjutkan konfirmasi pesanan melalui WhatsApp
                Admin Arum Bromo Villas agar pembayaran dapat segera diperiksa.
            </p>

            <div class="flex flex-col gap-3">

                <a href="{{ route('payment.whatsapp', $booking->booking_code) }}"
                   class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3.5 font-semibold text-white transition hover:bg-green-700">

                    <i class="fab fa-whatsapp text-xl"></i>
                    Konfirmasi melalui WhatsApp
                </a>

                <button type="button"
                    onclick="document.getElementById('whatsappConfirmationModal').close()"
                    class="w-full rounded-xl border border-gray-300 px-5 py-3 font-semibold text-gray-600 transition hover:bg-gray-100">

                    Nanti Saja
                </button>

            </div>

            <p class="mt-4 text-xs text-gray-400">
                Pastikan Anda sudah mengunggah bukti pembayaran yang benar.
            </p>

        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('whatsappConfirmationModal');

            if (modal) {
                modal.showModal();
            }
        });
    </script>
@endif

@include('layout.footer')
