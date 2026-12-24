
@include('layout.head')
@include('layout.header')

<div class="bg-gray-50 min-h-screen py-10">

    {{-- HERO --}}
    <section class="relative overflow-hidden bg-gray-900 pt-[var(--header-h)] text-white -mt-12">

        <img src="{{ asset('umum/images/icon-bromo2.jpg') }}"
             alt="{{ __('Fasilitas Arum Bromo Villas') }}"
             class="absolute inset-0 w-full h-full object-cover opacity-40">

        <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/30"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 py-20 sm:px-8 lg:px-12">

            <nav class="text-xs uppercase tracking-widest text-white/70 mb-6 mt-12">
                <a href="{{ url('/') }}" class="hover:text-white">{{ __('Beranda') }}</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ __('Kontak') }}</span>
            </nav>

            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/80">
                Arum Bromo Villas
            </p>

            <h1 class="mt-4 text-4xl sm:text-5xl font-semibold">
                {{ __('Kontak Kami') }}
            </h1>

            <p class="mt-5 max-w-2xl text-sm sm:text-base text-white/80 leading-relaxed">
                {{ __('Hubungi kami jika terdapat pertanyaan di Arum Bromo Villas.') }}
            </p>

        </div>
    </section>

    <!-- INFORMASI LOKASI -->
    <div class="max-w-7xl mx-auto px-4 mt-4">

        <div class="bg-white shadow-md p-6">

            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                {{ __('Informasi Lokasi Arum Bromo Villas') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- PETA DAN KONTAK -->
                <div class="space-y-4">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.7781147054175!2d113.02497617476745!3d-7.918230892105235!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6496830610aa9%3A0xdd49f037c1acf215!2sArum%20Bromo%20Villas!5e0!3m2!1sid!2sid!4v1755582563865!5m2!1sid!2sid"
                        class="w-full h-80 md:h-96 rounded-lg border border-gray-200"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                    <a href="https://maps.app.goo.gl/duxnZzf4bCrtwSc88"
                       target="_blank"
                       class="flex items-center justify-center gap-2 w-full md:w-64 px-4 py-3 bg-gray-800 text-white text-sm rounded-md shadow hover:bg-gray-700">

                        <i class="fas fa-map-marked-alt"></i>
                        {{ __('Buka Via Google Maps') }}
                    </a>

                    <!-- ALAMAT -->
                    <div class="flex items-start gap-3 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt text-gray-500 mt-1"></i>

                        <p>
                            Jl. Raya Bromo, Dusun II Jombok RT. 08/03,
                            Dusun 2, Sapikerep, Kecamatan Sukapura,
                            Kabupaten Probolinggo, Jawa Timur 67254.
                        </p>
                    </div>

                    <!-- KONTAK -->
                    <div class="pt-3 space-y-3">

                        <h3 class="font-semibold text-gray-800">
                            {{ __('Hubungi Kami') }}
                        </h3>

                        <div class="flex flex-wrap gap-3">

                            <a href="https://wa.me/62811306477"
                               target="_blank"
                               class="flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-lg shadow hover:bg-green-600">

                                <i class="fab fa-whatsapp text-xl"></i>
                                WhatsApp
                            </a>

                            <a href="https://instagram.com/arumbromovillas"
                               target="_blank"
                               class="flex items-center gap-2 bg-pink-500 text-white px-4 py-2 rounded-lg shadow hover:bg-pink-600">

                                <i class="fab fa-instagram text-xl"></i>
                                Instagram
                            </a>

                        </div>
                    </div>

                </div>

                <!-- INFORMASI SEKITAR -->
                <div class="space-y-5">

                    <!-- TAG LOKASI -->
                    <div class="flex flex-wrap gap-2">

                        <span class="px-3 py-2 bg-blue-50 text-blue-700 text-sm rounded-md">
                            <i class="fas fa-mountain mr-1"></i>
                            {{ __('Kawasan Pegunungan') }}
                        </span>

                        <span class="px-3 py-2 bg-green-50 text-green-700 text-sm rounded-md">
                            <i class="fas fa-tree mr-1"></i>
                            {{ __('Wisata Alam') }}
                        </span>

                        <span class="px-3 py-2 bg-orange-50 text-orange-700 text-sm rounded-md">
                            <i class="fas fa-camera mr-1"></i>
                            {{ __('Wisata Bromo') }}
                        </span>

                    </div>

                    <!-- INFORMASI PROPERTI -->
                    <div class="border rounded-lg p-4">

                        <h3 class="font-semibold text-gray-800 mb-3">
                            {{ __('Tentang Lokasi') }}
                        </h3>

                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ __('Arum Bromo Villas berada di kawasan Sapikerep, Kecamatan Sukapura, Kabupaten Probolinggo, Jawa Timur. Lokasinya berada di kawasan pegunungan dengan suasana alam yang sejuk dan pemandangan khas kawasan Bromo.') }}
                        </p>

                    </div>

                    <!-- INFORMASI WISATA -->
                    <div>

                        <h3 class="font-semibold text-gray-800 mb-3">
                            {{ __('Destinasi Wisata Kawasan Bromo') }}
                        </h3>

                        <ul class="space-y-3 text-sm text-gray-600">

                            <li class="flex items-start gap-3">
                                <i class="fas fa-mountain text-green-600 mt-1"></i>
                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ __('Gunung Bromo') }}
                                    </p>
                                    <p>
                                        {{ __('Destinasi wisata alam dan pegunungan yang menjadi ikon kawasan Bromo.') }}
                                    </p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <i class="fas fa-camera text-green-600 mt-1"></i>
                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ __('Kawasan Penanjakan') }}
                                    </p>
                                    <p>
                                        {{ __('Kawasan wisata untuk menikmati pemandangan matahari terbit.') }}
                                    </p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <i class="fas fa-leaf text-green-600 mt-1"></i>
                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ __('Lautan Pasir Bromo') }}
                                    </p>
                                    <p>
                                        {{ __('Area alam berupa hamparan pasir di kawasan Taman Nasional Bromo Tengger Semeru.') }}
                                    </p>
                                </div>
                            </li>

                        </ul>

                    </div>

                    <p class="text-xs text-gray-500">
                        {{ __('Informasi destinasi wisata ditampilkan sebagai gambaran kawasan sekitar. Jarak dan waktu tempuh dapat berbeda sesuai rute perjalanan.') }}
                    </p>

                </div>

            </div>
        </div>

        <hr>

        <!-- REVIEW CUSTOMER -->
        <div class="bg-white shadow-md p-6">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        {{ __('Review Customer') }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ __('Bagikan pengalaman Anda selama menginap di Arum Bromo Villas.') }}
                    </p>
                </div>

                <!-- RATING KESELURUHAN -->
                <div class="bg-yellow-50 rounded-lg px-5 py-3">

                    <div class="flex items-center gap-2">

                        <i class="fas fa-star text-yellow-400 text-xl"></i>

                        <span class="text-xl font-bold text-gray-800">
                            {{ number_format($rataRating, 1) }}
                        </span>

                        <span class="text-sm text-gray-500">
                            / 5
                        </span>

                    </div>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ __('Dari') }} {{ $totalReview }} {{ __('review customer') }}
                    </p>

                </div>

            </div>

            <!-- ALERT -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded-lg mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM REVIEW -->
            <div class="border rounded-lg p-5 mb-8">

                <h3 class="font-semibold text-gray-800 mb-4">
                    {{ __('Tulis Review Anda') }}
                </h3>

                <form action="{{ route('review.store') }}"
                      method="POST"
                      class="space-y-4">

                    @csrf

                    <!-- NAMA -->
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('Nama Anda') }}
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               placeholder="{{ __('Masukkan nama Anda') }}"
                               required
                               maxlength="255"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                    <!-- KETERANGAN -->
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('Review Anda') }}
                        </label>

                        <textarea name="keterangan"
                                  rows="4"
                                  placeholder="{{ __('Ceritakan pengalaman Anda...') }}"
                                  required
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('keterangan') }}</textarea>

                    </div>

                    <!-- RATING -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('Berikan Rating') }}
                        </label>

                        <div class="flex items-center gap-1" id="starRating">

                            @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                        class="star text-4xl text-gray-300 cursor-pointer"
                                        data-value="{{ $i }}">
                                    ★
                                </button>
                            @endfor

                            <span id="ratingText" class="text-sm text-gray-500 ml-2">
                                {{ __('Pilih rating') }}
                            </span>

                        </div>

                        <input type="hidden"
                               name="rating"
                               id="ratingInput"
                               value="{{ old('rating') }}"
                               required>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">

                        <i class="fas fa-paper-plane mr-2"></i>
                        {{ __('Kirim Review') }}

                    </button>

                </form>

            </div>

            <!-- DAFTAR REVIEW -->
            <div>

                <h3 class="font-semibold text-gray-800 mb-5">
                    {{ __('Review dari Customer') }}
                </h3>

                @forelse($reviews as $review)

                    <div class="border-b border-gray-200 py-5 last:border-0">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <h4 class="font-semibold text-gray-800">
                                    {{ $review->nama }}
                                </h4>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ \Carbon\Carbon::parse($review->created_at)->locale(app()->getLocale())->translatedFormat('d F Y') }}
                                </p>

                            </div>

                            <!-- BINTANG REVIEW -->
                            <div class="flex items-center gap-1">

                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor

                            </div>

                        </div>

                        <p class="text-sm text-gray-600 mt-3 leading-relaxed">
                            {{ $review->keterangan }}
                        </p>

                    </div>

                @empty

                    <div class="text-center py-10">

                        <i class="far fa-comment-dots text-4xl text-gray-300 mb-3"></i>

                        <p class="text-gray-500">
                            {{ __('Belum ada review customer.') }}
                        </p>

                        <p class="text-sm text-gray-400 mt-1">
                            {{ __('Jadilah customer pertama yang memberikan review!') }}
                        </p>

                    </div>

                @endforelse

                <!-- PAGINATION -->
                <div class="mt-5">
                    {{ $reviews->fragment('review')->links() }}
                </div>

            </div>

        </div>

    </div>
</div>

<!-- SCRIPT RATING BINTANG -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const stars = document.querySelectorAll('#starRating .star');
    const ratingInput = document.getElementById('ratingInput');
    const ratingText = document.getElementById('ratingText');

    const selectRatingText = @json(__('Pilih rating'));
    const ratingFromText = @json(__('dari'));

    function updateStars(rating) {

        stars.forEach(function (star) {

            const value = parseInt(star.dataset.value);

            if (value <= rating) {
                star.classList.remove('text-gray-300');
                star.classList.add('text-yellow-400');
            } else {
                star.classList.remove('text-yellow-400');
                star.classList.add('text-gray-300');
            }

        });

        ratingText.textContent = rating > 0
            ? rating + ' ' + ratingFromText + ' 5'
            : selectRatingText;
    }

    stars.forEach(function (star) {

        star.addEventListener('click', function () {

            const rating = parseInt(this.dataset.value);

            ratingInput.value = rating;

            updateStars(rating);

        });

    });

    updateStars(parseInt(ratingInput.value) || 0);

});
</script>

@include('layout.footer')
