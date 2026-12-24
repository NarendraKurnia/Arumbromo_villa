@include('layout.head')
@include('layout.header')

{{-- HERO --}}
<section class="relative overflow-hidden bg-brand-black pt-[var(--header-h)] text-white">

    <img src="{{ asset('umum/images/icon-bromo2.jpg') }}"
         alt="Arum Bromo Villas"
         class="absolute inset-0 h-full w-full object-cover opacity-40">

    <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-black/40 to-black/30"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20 lg:px-12 lg:py-28">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="text-xs uppercase tracking-widest text-white/60">

            <a href="{{ url('/') }}" class="hover:text-white">
                {{ __('Beranda') }}
            </a>

            <span class="mx-2">/</span>

            <a href="{{ route('room.index') }}" class="hover:text-white">
                {{ __('Kamar') }}
            </a>

            <span class="mx-2">/</span>

            <span class="text-white">
                {{ __('Ketersediaan Kamar') }}
            </span>

        </nav>

        <p class="mt-6 text-xs font-semibold uppercase tracking-[0.3em] text-white/80">
            <span class="mr-2 inline-block h-2 w-2 rounded-full bg-brand-red"></span>
            Arum Bromo Villas
        </p>

        <h1 class="mt-4 max-w-3xl font-heading text-4xl font-semibold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
            {{ __('Temukan Kamar untuk Pengalaman Menginap Terbaik') }}
        </h1>

        <p class="mt-5 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
            {{ __('Nikmati kenyamanan menginap dengan berbagai pilihan tipe kamar yang dapat disesuaikan dengan kebutuhan Anda.') }}
        </p>

    </div>
</section>

<main class="min-h-screen bg-gray-50 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- JUDUL HALAMAN --}}
        <div class="mb-8 mt-12">

            <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
                {{ __('Ketersediaan Kamar') }}
            </h1>

            <p class="mt-2 text-gray-500">
                {{ __('Temukan kamar terbaik untuk menginap di Arum Bromo Villas.') }}
            </p>

        </div>

        {{-- INFORMASI PENCARIAN --}}
        <div class="mb-8 rounded-xl bg-white p-5 shadow-sm">

            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">

                {{-- Check-in --}}
                <div>
                    <p class="text-sm text-gray-500">
                        {{ __('Check-in') }}
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $checkIn->format('d M Y') }}
                    </p>
                </div>

                {{-- Check-out --}}
                <div>
                    <p class="text-sm text-gray-500">
                        {{ __('Check-out') }}
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $checkOut->format('d M Y') }}
                    </p>
                </div>

                {{-- Durasi --}}
                <div>
                    <p class="text-sm text-gray-500">
                        {{ __('Durasi') }}
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $totalNights }} {{ __('Malam') }}
                    </p>
                </div>

                {{-- Jumlah Tamu --}}
                <div>
                    <p class="text-sm text-gray-500">
                        {{ __('Jumlah Tamu') }}
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $dewasa }} {{ __('Dewasa') }},
                        {{ $anak }} {{ __('Anak') }}
                    </p>
                </div>

            </div>

        </div>

        {{-- HASIL KAMAR --}}
        @forelse($availableRooms as $item)

            @php
                $room = $item['room'];
                $primaryImage = $room->images->first();
            @endphp

            <div class="mb-6 overflow-hidden rounded-2xl bg-white shadow-sm">

                <div class="grid grid-cols-1 md:grid-cols-3">

                    {{-- GAMBAR --}}
                    <div class="h-56 md:h-full">

                        @if($primaryImage)

                            <img
                                src="{{ asset('umum/images/' . $primaryImage->image) }}"
                                alt="{{ __($room->name) }}"
                                class="h-full w-full object-cover">

                        @else

                            <div class="flex min-h-56 h-full w-full items-center justify-center bg-gray-200">
                                <span class="text-gray-400">
                                    {{ __('Gambar tidak tersedia') }}
                                </span>
                            </div>

                        @endif

                    </div>

                    {{-- INFORMASI KAMAR --}}
                    <div class="p-6">

                        <h2 class="text-xl font-bold text-gray-800">
                            {{ __($room->name) }}
                        </h2>

                        <p class="mt-2 text-sm text-gray-500">
                            {{ __($room->description) }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-4 text-sm text-gray-600">

                            <span>
                                {{ __('Kapasitas') }}:
                                {{ $room->capacity }} {{ __('Orang') }}
                            </span>

                            <span>
                                {{ __('Luas') }}:
                                {{ $room->room_size ?? '-' }}
                            </span>

                        </div>

                        <p class="mt-5 font-semibold text-green-600">
                            {{ __('Tersedia') }}
                            {{ $item['available_units'] }}
                            {{ __('Unit') }}
                        </p>

                    </div>

                    {{-- HARGA DAN BOOKING --}}
                    <div class="flex flex-col justify-between bg-gray-50 p-6">

                        <div>

                            <p class="mb-2 text-sm text-gray-500">
                                {{ __('Rincian Harga') }}
                            </p>

                            <div class="mt-4 border-t pt-4">

                                <p class="text-sm text-gray-500">
                                    {{ __('Total') }}
                                    {{ $item['total_nights'] }}
                                    {{ __('Malam') }}
                                </p>

                                <p class="mt-1 text-2xl font-bold text-amber-700">
                                    Rp{{ number_format($item['total_price'], 0, ',', '.') }}
                                </p>

                            </div>

                        </div>

                        <div class="mt-6 space-y-3">

                            {{-- PESAN KAMAR --}}
                            <a href="{{ route('booking.index', [
                                'room_id' => $room->id,
                                'check_in' => request('check_in'),
                                'check_out' => request('check_out'),
                                'dewasa' => request('dewasa', 1),
                                'anak' => request('anak', 0),
                            ]) }}"
                               class="block rounded-lg bg-amber-600 py-3 text-center font-semibold text-white transition hover:bg-amber-700">

                                {{ __('Pesan Kamar') }}

                            </a>

                            {{-- DETAIL KAMAR --}}
                            <a href="{{ route('room.detail', $room->slug) }}"
                               class="block text-center text-sm font-semibold text-brand-black transition hover:text-brand-red">

                                {{ __('Lihat Detail Kamar') }}

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            {{-- KAMAR TIDAK TERSEDIA --}}
            <div class="rounded-2xl bg-white p-10 text-center shadow-sm">

                <h2 class="text-xl font-bold text-gray-800">
                    {{ __('Kamar Tidak Tersedia') }}
                </h2>

                <p class="mt-3 text-gray-500">
                    {{ __('Maaf, tidak ditemukan kamar yang tersedia untuk tanggal dan jumlah tamu yang dipilih.') }}
                </p>

                <a href="{{ route('room.index') }}"
                   class="mt-6 inline-block rounded-lg bg-amber-600 px-6 py-3 text-white transition hover:bg-amber-700">

                    {{ __('Cari Tanggal Lain') }}

                </a>

            </div>

        @endforelse

    </div>

</main>

@include('layout.footer')