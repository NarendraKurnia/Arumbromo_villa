@extends('layout.wrapper')

@section('title', 'Arum Bromo Villas')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA FASILITAS
    |--------------------------------------------------------------------------
    */
    $facilities = [
        [
            'title' => __('Kolam Renang Privat'),
            'description' => __('Setiap villa punya kolam sendiri untuk berenang sepuasnya.')
        ],
        [
            'title' => __('Sarapan Harian'),
            'description' => __('Menu lokal dan internasional disiapkan segar tiap pagi.')
        ],
        [
            'title' => __('WiFi Cepat'),
            'description' => __('Cocok untuk liburan sambil bekerja jarak jauh.')
        ],
        [
            'title' => __('Antar-Jemput Bandara'),
            'description' => __('Layanan transfer nyaman dari dan ke bandara.')
        ],
        [
            'title' => __('Keamanan 24 Jam'),
            'description' => __('Petugas jaga dan CCTV di area villa setiap saat.')
        ],
        [
            'title' => __('Layanan Concierge'),
            'description' => __('Bantu atur tur, spa, hingga makan malam privat.')
        ],
    ];
@endphp

@section('content')

{{-- HERO + FORM BOOKING --}}
<section id="booking"
    class="relative flex min-h-[85vh] flex-col overflow-hidden bg-brand-black pt-[var(--header-h)] text-white">

    <img src="{{asset('umum/images/Arum-Bromo-Villas-teras.jpg') }}"
        alt="Arum Bromo Villas"
        class="absolute inset-0 h-full w-full object-cover"
        fetchpriority="high">

    <div class="absolute inset-0 bg-black/40"></div>
    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-brand-black to-transparent"></div>

    <div class="relative z-10 mt-auto px-4 pb-10 pt-20 sm:px-6 lg:px-10 lg:pb-16">

        <h1 class="mt-8 max-w-3xl font-heading text-4xl font-semibold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
            {{ __('Menginap Tenang di Villa Impian Anda') }}
        </h1>

        {{-- FORM BOOKING --}}
        <form action="{{ route('availability.index') }}"
            method="GET"
            class="mt-16 overflow-hidden rounded-2xl border border-white/30 bg-white/10 text-white shadow-2xl shadow-black/20 backdrop-blur-md">

            {{-- Judul Form --}}
            <div class="flex items-center justify-between gap-4 border-b border-white/20 bg-black/20 px-5 py-4 sm:px-6">

                <div class="flex items-center gap-3">
                    <span class="h-2.5 w-2.5 rounded-full bg-brand-red"></span>

                    <h2 class="font-heading text-sm font-semibold uppercase tracking-widest text-white sm:text-base">
                        {{ __('Cek Ketersediaan Kamar') }}
                    </h2>
                </div>

                <p class="hidden text-xs text-white/60 sm:block">
                    {{ __('Pilih tanggal dan jumlah tamu') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.3fr_1.3fr_1fr_1fr_auto]">

                {{-- CHECK-IN --}}
                <label for="check_in"
                    class="group flex cursor-pointer items-center gap-4 border-b border-white/20 px-5 py-4 transition hover:bg-white/10 focus-within:bg-white/15 sm:border-r lg:border-b-0">

                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/15 text-white transition group-focus-within:bg-brand-red">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[11px] font-semibold uppercase tracking-widest text-white/70">
                            {{ __('Check-in') }}
                        </span>

                        <input type="date"
                            name="check_in"
                            id="check_in"
                            min="{{ date('Y-m-d') }}"
                            value="{{ request('check_in') }}"
                            required
                            class="mt-1 w-full bg-transparent text-sm font-semibold text-white outline-none [color-scheme:dark]">
                    </span>
                </label>

                {{-- CHECK-OUT --}}
                <label for="check_out"
                    class="group flex cursor-pointer items-center gap-4 border-b border-white/20 px-5 py-4 transition hover:bg-white/10 focus-within:bg-white/15 lg:border-b-0 lg:border-r">

                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/15 text-white transition group-focus-within:bg-brand-red">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/>
                        </svg>
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[11px] font-semibold uppercase tracking-widest text-white/70">
                            {{ __('Check-out') }}
                        </span>

                        <input type="date"
                            name="check_out"
                            id="check_out"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            value="{{ request('check_out') }}"
                            required
                            class="mt-1 w-full bg-transparent text-sm font-semibold text-white outline-none [color-scheme:dark]">
                    </span>
                </label>

                {{-- DEWASA --}}
                <label class="group flex cursor-pointer items-center gap-4 border-b border-white/20 px-5 py-4 transition hover:bg-white/10 focus-within:bg-white/15 sm:border-r lg:border-b-0">

                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/15 text-white transition group-focus-within:bg-brand-red">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[11px] font-semibold uppercase tracking-widest text-white/70">
                            {{ __('Dewasa') }}
                        </span>

                        <input type="number"
                            name="dewasa"
                            min="1"
                            value="{{ request('dewasa', 2) }}"
                            required
                            class="mt-1 w-full bg-transparent text-sm font-semibold text-white outline-none">
                    </span>
                </label>

                {{-- ANAK --}}
                <label class="group flex cursor-pointer items-center gap-4 border-b border-white/20 px-5 py-4 transition hover:bg-white/10 focus-within:bg-white/15 lg:border-b-0 lg:border-r">

                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/15 text-white transition group-focus-within:bg-brand-red">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="7" r="3.5"/>
                            <path d="M5 21v-1a7 7 0 0 1 14 0v1"/>
                        </svg>
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[11px] font-semibold uppercase tracking-widest text-white/70">
                            {{ __('Anak-anak') }}
                        </span>

                        <input type="number"
                            name="anak"
                            min="0"
                            value="{{ request('anak', 0) }}"
                            class="mt-1 w-full bg-transparent text-sm font-semibold text-white outline-none">
                    </span>
                </label>

                {{-- BUTTON CARI --}}
                <div class="p-3 sm:col-span-2 lg:col-span-1 lg:flex">

                    <button type="submit"
                        class="flex min-h-[60px] w-full items-center justify-center gap-2 rounded-xl bg-brand-red/90 px-8 py-4 text-sm font-semibold uppercase tracking-widest text-white shadow-lg shadow-brand-red/30 transition hover:bg-brand-red active:scale-[0.98] lg:w-auto">

                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>

                        {{ __('Cari Kamar') }}
                    </button>

                </div>
            </div>
        </form>
    </div>

    {{-- STATISTIK --}}
    <div class="relative z-10 grid grid-cols-2 border-t border-white/15 lg:grid-cols-3">

        @foreach ([
            ['10+', __('Kamar Pilihan')],
            ['500+', __('Tamu Puas')],
            ['4.9', __('Rating Rata-rata')]
        ] as $i => [$number, $label])

            <div class="px-4 py-6 sm:px-6 lg:px-10
                {{ $i > 0 ? 'border-l border-white/15' : '' }}
                {{ $i === 2 ? 'col-span-2 border-t border-l-0 lg:col-span-1 lg:border-l lg:border-t-0' : '' }}">

                <div class="font-heading text-4xl font-semibold leading-none lg:text-5xl">
                    {{ $number }}
                </div>

                <div class="mt-2 text-[11px] uppercase tracking-widest text-white/50">
                    {{ $label }}
                </div>
            </div>

        @endforeach

    </div>
</section>


{{-- SUB NAV STICKY --}}
<nav class="sticky top-[var(--header-h)] z-40 h-[var(--subnav-h)] border-b border-brand-stroke bg-white"
    aria-label="{{ __('Bagian halaman') }}">

    <ul class="flex h-full overflow-x-auto lg:grid lg:grid-cols-4 [scrollbar-width:none]">

        @foreach ([
            ['#tentang', __('Tentang Kami')],
            ['#villa', __('Pilihan Kamar')],
            ['#fasilitas', __('Fasilitas')],
            ['#testimoni', __('Testimoni')]
        ] as $i => [$href, $label])

            <li class="shrink-0 {{ $i ? 'border-l border-brand-stroke' : '' }} lg:shrink">

                <a href="{{ $href }}"
                    class="flex h-full items-center justify-center whitespace-nowrap px-6 text-xs font-semibold uppercase tracking-widest transition-colors hover:bg-brand-red hover:text-white">

                    {{ $label }}

                </a>
            </li>

        @endforeach

    </ul>
</nav>


{{-- TENTANG KAMI --}}
<section id="tentang" class="scroll-mt-nav bg-white">

    <div class="grid grid-cols-1 lg:grid-cols-[2fr_1px_3fr]">

        <div class="px-4 pt-16 sm:px-6 lg:px-10 lg:pt-24">

            <h2 class="font-heading text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                {{ __('Tentang Arum Bromo Villas') }}
            </h2>

        </div>

        <div class="hidden bg-brand-stroke lg:block"></div>

        <div class="px-4 pb-16 pt-6 sm:px-6 lg:px-12 lg:pb-24 lg:pt-24">

            <p class="font-heading text-xl font-medium leading-snug sm:text-2xl">
                {{ __('Nikmati pengalaman menginap yang nyaman dan menyenangkan bersama Arum Bromo Villas.') }}
            </p>

            <p class="mt-6 font-light leading-relaxed text-brand-black/70">
                {{ __('Kami menghadirkan suasana menginap yang nyaman dengan pelayanan ramah dan fasilitas yang mendukung kebutuhan liburan Anda.') }}
            </p>

            <p class="mt-4 font-light leading-relaxed text-brand-black/70">
                {{ __('Lakukan pemesanan langsung melalui website kami untuk mendapatkan informasi kamar dan proses booking yang lebih mudah.') }}
            </p>

        </div>
    </div>
</section>


{{-- BANNER PENUH --}}
<section class="relative h-[60vh] overflow-hidden lg:h-[80vh]">

    <img src="{{asset('umum/images/Arum-Bromo-Villas-taman.jpg') }}"
        alt="Villa"
        class="absolute inset-0 h-full w-full object-cover"
        loading="lazy">

    <div class="absolute inset-0 bg-black/30"></div>

    <div class="relative z-10 grid h-full place-items-center px-4 text-center">

        <h2 class="max-w-4xl font-heading text-4xl font-semibold leading-[0.95] tracking-tight text-white sm:text-6xl lg:text-7xl">
            {{ __('Ketenangan Dimulai dari Pintu Villa') }}
        </h2>

    </div>
</section>


{{-- PILIHAN KAMAR --}}
<section id="villa" class="scroll-mt-nav bg-white px-4 py-16 sm:px-6 lg:px-10 lg:py-24">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <div>

            <p class="text-xs font-medium uppercase tracking-widest">
                <span class="mr-2 inline-block h-2 w-2 rounded-full bg-brand-red"></span>
                {{ __('Pilihan Kamar') }}
            </p>

            <h2 class="mt-3 font-heading text-4xl font-semibold tracking-tight sm:text-5xl">
                {{ __('Temukan Pilihan Kamar Terbaik') }}
            </h2>

        </div>

        <a href="{{ url('/kamar') }}"
            class="text-sm font-semibold uppercase tracking-widest text-brand-red hover:underline">
            {{ __('Lihat semua') }} →
        </a>

    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

        @forelse ($rooms as $room)

            @php
                $roomImage = $room->images->firstWhere('is_primary', 1)
                    ?? $room->images->first();
            @endphp

            <article class="group overflow-hidden rounded-lg bg-[#eeeeee]">

                {{-- FOTO KAMAR --}}
                <div class="aspect-[4/3] overflow-hidden bg-gray-200">

                    @if ($roomImage)

                        <img src="{{ asset('umum/images/' . $roomImage->image) }}"
                            alt="{{ $room->name }}"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">

                    @else

                        <div class="flex h-full items-center justify-center text-gray-400">
                            <span class="text-sm">
                                {{ __('Foto kamar belum tersedia') }}
                            </span>
                        </div>

                    @endif

                </div>

                {{-- INFORMASI KAMAR --}}
                <div class="p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-brand-red">
                        {{ $room->villa->name ?? 'Arum Bromo Villas' }}
                    </p>

                    <h3 class="mt-1 font-heading text-2xl font-semibold">
                        {{ $room->name }}
                    </h3>

                    <p class="mt-2 line-clamp-2 text-sm text-brand-black/60">
                        {{ $room->description ?? __('Nikmati kenyamanan menginap bersama Arum Bromo Villas.') }}
                    </p>

                    {{-- DETAIL KAMAR --}}
                    <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-sm text-brand-black/60">

                        <span>
                            ♙ {{ $room->capacity }} {{ __('Tamu') }}
                        </span>

                        @if ($room->room_size)
                            <span>
                                ◈ {{ $room->room_size }}
                            </span>
                        @endif

                    </div>

                    {{-- HARGA --}}
                    <div class="mt-5 flex items-center justify-between border-t border-brand-stroke pt-4">

                        <p>
                            <span class="font-heading text-xl font-semibold">
                                Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                            </span>

                            <span class="text-xs text-brand-black/50">
                                / {{ __('malam') }}
                            </span>
                        </p>

                        <a href="{{ url('/kamar/' . $room->slug) }}"
                            class="rounded-md bg-brand-black px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-brand-red">

                            {{ __('Pesan') }}

                        </a>

                    </div>

                </div>
            </article>

        @empty

            <div class="col-span-full py-16 text-center">

                <h3 class="font-heading text-xl font-semibold text-brand-black">
                    {{ __('Belum Ada Kamar Tersedia') }}
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Silakan kembali lagi untuk melihat pilihan kamar kami.') }}
                </p>

            </div>

        @endforelse

    </div>
</section>


{{-- FASILITAS --}}
<section id="fasilitas"
    class="scroll-mt-nav border-y border-brand-stroke-dark bg-brand-black px-4 py-16 text-white sm:px-6 lg:px-10 lg:py-24">

    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

        <h2 class="max-w-xl font-heading text-4xl font-semibold tracking-tight sm:text-5xl">
            {{ __('Fasilitas di Setiap Menginap') }}
        </h2>

        <p class="max-w-md font-light text-white/60 lg:text-right">
            {{ __('Semua yang Anda butuhkan untuk liburan nyaman, sudah kami siapkan.') }}
        </p>

    </div>

    <div class="mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">

        @foreach ($facilities as $i => $facility)

            <div class="group rounded-lg bg-white/[0.03] p-6 transition-colors hover:bg-white/[0.06] lg:p-8">

                <div class="grid h-14 w-14 place-items-center rounded-xl bg-brand-red font-heading text-xl font-semibold">
                    {{ $i + 1 }}
                </div>

                <h3 class="mt-6 font-heading text-xl font-semibold lg:text-2xl">
                    {{ $facility['title'] }}
                </h3>

                <span class="mt-3 block h-1 w-8 bg-brand-red transition-all duration-300 group-hover:w-14"></span>

                <p class="mt-4 text-sm font-light leading-relaxed text-white/55 group-hover:text-white/80">
                    {{ $facility['description'] }}
                </p>

            </div>

        @endforeach

    </div>
</section>


{{-- TESTIMONI CUSTOMER --}}
<section id="testimoni"
    class="scroll-mt-nav bg-brand-black px-4 py-16 sm:px-6 lg:px-10 lg:py-24">

    <div class="rounded-xl bg-[#f5f5f5] px-4 py-14 sm:px-8 lg:px-12 lg:py-20">

        {{-- HEADER --}}
        <p class="text-xs font-medium uppercase tracking-widest">
            <span class="mr-2 inline-block h-2 w-2 rounded-full bg-brand-red"></span>
            {{ __('Kata Mereka') }}
        </p>

        <h2 class="mt-4 font-heading text-4xl font-semibold tracking-tight sm:text-5xl">
            {{ __('Cerita dari') }}
            <span class="text-brand-red">{{ __('Tamu') }}</span>
            {{ __('Kami') }}
        </h2>

        @php
            $latestReviews = collect($reviews)
                ->sortByDesc('created_at')
                ->take(20)
                ->values();

            $reviewPages = $latestReviews->chunk(4);
        @endphp

        @if($latestReviews->isNotEmpty())

            <div id="review-slider" class="mt-10">

                {{-- REVIEW SLIDES --}}
                <div aria-live="polite">

                    @foreach($reviewPages as $page)

                        <div data-review-page>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                                @foreach($page as $review)

                                    @php
                                        $nama = data_get($review, 'nama') ?: __('Pengunjung');

                                        $komentar = data_get($review, 'keterangan') ?? '';

                                        $rating = max(0, min(5,
                                            (int) (data_get($review, 'rating') ?? 5)
                                        ));

                                        $createdAt = data_get($review, 'created_at');

                                        $waktu = $createdAt
                                            ? \Illuminate\Support\Carbon::parse($createdAt)
                                                ->locale('id')
                                                ->diffForHumans()
                                            : null;

                                        $initial = mb_strtoupper(mb_substr($nama, 0, 1));
                                    @endphp

                                    <figure class="flex min-h-[250px] flex-col rounded-xl
                                        border border-gray-200 bg-white p-6 shadow-sm
                                        transition-shadow duration-300 hover:shadow-lg">

                                        {{-- RATING --}}
                                        <div class="flex items-center gap-1"
                                            aria-label="{{ $rating }} {{ __('bintang') }}">

                                            @for($i = 1; $i <= 5; $i++)
                                                <span aria-hidden="true"
                                                    class="text-xl {{ $i <= $rating ? 'text-[#F5B301]' : 'text-gray-300' }}">
                                                    ★
                                                </span>
                                            @endfor

                                        </div>

                                        {{-- KOMENTAR --}}
                                        <blockquote class="mt-4 flex-1 whitespace-pre-line
                                            text-sm leading-relaxed text-brand-black/80">
                                            @if($komentar !== '')
                                                “{{ $komentar }}”
                                            @else
                                                {{ __('Belum ada keterangan ulasan.') }}
                                            @endif
                                        </blockquote>

                                        {{-- IDENTITAS DAN WAKTU --}}
                                        <figcaption class="mt-6 flex items-center gap-3
                                            border-t border-gray-200 pt-4">

                                            <div class="flex h-10 w-10 shrink-0 items-center
                                                justify-center rounded-full bg-brand-red
                                                font-heading font-semibold text-white">
                                                {{ $initial }}
                                            </div>

                                            <div class="min-w-0">

                                                <p class="break-words font-heading text-sm
                                                    font-semibold uppercase text-[#C4141B]">
                                                    {{ $nama }}
                                                </p>

                                                @if($waktu)
                                                    <p class="mt-1 flex items-center gap-1.5
                                                        text-xs text-gray-500">

                                                        {{-- ICON JAM --}}
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-3.5 w-3.5 shrink-0"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                            aria-hidden="true">
                                                            <circle cx="12" cy="12" r="9"/>
                                                            <path stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M12 7v5l3 2"/>
                                                        </svg>

                                                        {{ $waktu }}

                                                    </p>
                                                @endif

                                            </div>

                                        </figcaption>

                                    </figure>

                                @endforeach

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- NAVIGATION --}}
                @if($reviewPages->count() > 1)

                    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">

                        {{-- COUNTER --}}
                        <p id="review-counter" class="text-sm text-gray-500"></p>

                        <div class="flex items-center gap-3">

                            {{-- PREVIOUS --}}
                            <button type="button"
                                id="review-prev"
                                aria-label="{{ __('Review sebelumnya') }}"
                                class="flex h-10 w-10 items-center justify-center rounded-full
                                    border border-gray-300 bg-white text-brand-black
                                    transition hover:border-brand-red hover:bg-brand-red
                                    hover:text-white disabled:cursor-not-allowed
                                    disabled:opacity-40">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    aria-hidden="true">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 18l-6-6 6-6"/>
                                </svg>

                            </button>

                            {{-- DOTS --}}
                            <div id="review-dots" class="flex items-center gap-2"></div>

                            {{-- NEXT --}}
                            <button type="button"
                                id="review-next"
                                aria-label="{{ __('Review berikutnya') }}"
                                class="flex h-10 w-10 items-center justify-center rounded-full
                                    border border-gray-300 bg-white text-brand-black
                                    transition hover:border-brand-red hover:bg-brand-red
                                    hover:text-white disabled:cursor-not-allowed
                                    disabled:opacity-40">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    aria-hidden="true">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 18l6-6-6-6"/>
                                </svg>

                            </button>

                        </div>

                    </div>

                @endif

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="py-12 text-center">

                <h3 class="font-heading text-xl font-semibold">
                    {{ __('Belum Ada Review') }}
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Jadilah pengunjung pertama yang memberikan ulasan.') }}
                </p>

            </div>

        @endif

    </div>

</section>


{{-- REVIEW SLIDER SCRIPT --}}
<script>
(() => {
    const slider = document.getElementById('review-slider');

    if (!slider) return;

    const pages = Array.from(slider.querySelectorAll('[data-review-page]'));

    const prev = document.getElementById('review-prev');
    const next = document.getElementById('review-next');
    const dots = document.getElementById('review-dots');
    const counter = document.getElementById('review-counter');

    let current = 0;

    if (!pages.length) return;

    // Hanya satu halaman
    if (pages.length === 1) {
        pages[0].hidden = false;
        return;
    }

    function showPage(index) {
        current = Math.max(0, Math.min(index, pages.length - 1));

        pages.forEach((page, i) => {
            page.hidden = i !== current;
        });

        prev.disabled = current === 0;
        next.disabled = current === pages.length - 1;

        counter.textContent =
            `Halaman ${current + 1} dari ${pages.length}`;

        Array.from(dots.children).forEach((dot, i) => {
            dot.className = i === current
                ? 'h-2.5 w-6 rounded-full bg-brand-red transition-all'
                : 'h-2.5 w-2.5 rounded-full bg-gray-300 transition-all hover:bg-gray-400';

            dot.setAttribute('aria-current', i === current ? 'true' : 'false');
        });
    }

    // Buat indikator halaman
    pages.forEach((page, i) => {
        const dot = document.createElement('button');

        dot.type = 'button';
        dot.setAttribute('aria-label', `Halaman review ${i + 1}`);

        dot.addEventListener('click', () => showPage(i));

        dots.appendChild(dot);
    });

    prev.addEventListener('click', () => showPage(current - 1));

    next.addEventListener('click', () => showPage(current + 1));

    // Navigasi keyboard saat fokus berada di slider
    slider.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            showPage(current + 1);
        }

        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            showPage(current - 1);
        }
    });

    showPage(0);
})();
</script>


{{-- CTA --}}
<section class="border-t border-brand-stroke-dark bg-brand-black">

    <a href="#booking"
        class="group mx-auto flex flex-col items-start gap-3 px-4 py-16
            sm:px-6 lg:px-10 lg:py-24">

        <span class="text-xs font-semibold uppercase tracking-widest
            text-white/60 group-hover:text-white">
            {{ __('Siap berlibur?') }}
        </span>

        <span class="font-heading text-4xl font-semibold text-white sm:text-6xl">
            {{ __('Booking Sekarang') }} →
        </span>

    </a>

</section>

@endsection