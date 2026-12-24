
@include('layout.head')
@include('layout.header')

<main class="bg-gray-50 min-h-screen">

    <!-- HERO FASILITAS -->
    <section class="relative overflow-hidden bg-gray-900 pt-[var(--header-h)] text-white -mt-12">

        <img src="{{ asset('umum/images/icon-bromo2.jpg') }}"
             alt="{{ __('Fasilitas Arum Bromo Villas') }}"
             class="absolute inset-0 w-full h-full object-cover opacity-40">

        <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/30"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 py-20 sm:px-8 lg:px-12">

            <nav class="text-xs uppercase tracking-widest text-white/70 mb-6 mt-12">
                <a href="{{ url('/') }}" class="hover:text-white">
                    {{ __('Beranda') }}
                </a>

                <span class="mx-2">/</span>

                <span class="text-white">
                    {{ __('Fasilitas') }}
                </span>
            </nav>

            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/80">
                Arum Bromo Villas
            </p>

            <h1 class="mt-4 text-4xl sm:text-5xl font-semibold">
                {{ __('Fasilitas Kami') }}
            </h1>

            <p class="mt-5 max-w-2xl text-sm sm:text-base text-white/80 leading-relaxed">
                {{ __('Temukan berbagai fasilitas yang tersedia untuk memberikan kenyamanan selama Anda menginap di Arum Bromo Villas.') }}
            </p>

        </div>

    </section>


    <!-- GALERI FASILITAS -->
    <section class="max-w-7xl mx-auto px-4 py-12">

        <div class="mb-7">

            <h2 class="text-2xl font-bold text-gray-800">
                {{ __('Semua Fasilitas di Arum Bromo Villas') }}
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                {{ __('Lihat berbagai fasilitas yang dapat Anda nikmati selama menginap. Klik foto untuk melihat galeri lebih lengkap.') }}
            </p>

        </div>


        <!-- GRID FASILITAS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5">

            <!-- AREA VILLA -->
            <div class="relative rounded-xl overflow-hidden cursor-pointer group shadow"
                 onclick="openGallery('bar')">

                <img src="{{ asset('umum/images/exam-image1.jpeg') }}"
                     alt="{{ __('Area Villa') }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 text-white px-4 py-3">
                    <h3 class="font-semibold text-sm">
                        {{ __('Area Villa') }}
                    </h3>
                    <p class="text-xs text-gray-200 mt-1">
                        {{ __('Lihat Foto') }}
                    </p>
                </div>

            </div>


            <!-- KAMAR -->
            <div class="relative rounded-xl overflow-hidden cursor-pointer group shadow"
                 onclick="openGallery('room')">

                <img src="{{ asset('umum/images/exam-image2.jpeg') }}"
                     alt="{{ __('Fasilitas Kamar') }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 text-white px-4 py-3">
                    <h3 class="font-semibold text-sm">
                        {{ __('Fasilitas Kamar') }}
                    </h3>
                    <p class="text-xs text-gray-200 mt-1">
                        {{ __('Lihat Foto') }}
                    </p>
                </div>

            </div>


            <!-- AREA MAKAN -->
            <div class="relative rounded-xl overflow-hidden cursor-pointer group shadow"
                 onclick="openGallery('meeting')">

                <img src="{{ asset('umum/images/exam-image3.jpeg') }}"
                     alt="{{ __('Area Makan') }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 text-white px-4 py-3">
                    <h3 class="font-semibold text-sm">
                        {{ __('Area Makan') }}
                    </h3>
                    <p class="text-xs text-gray-200 mt-1">
                        {{ __('Lihat Foto') }}
                    </p>
                </div>

            </div>


            <!-- AREA BERSANTAI -->
            <div class="relative rounded-xl overflow-hidden cursor-pointer group shadow"
                 onclick="openGallery('gym')">

                <img src="{{ asset('umum/images/exam-image4.jpeg') }}"
                     alt="{{ __('Area Bersantai') }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 text-white px-4 py-3">
                    <h3 class="font-semibold text-sm">
                        {{ __('Area Bersantai') }}
                    </h3>
                    <p class="text-xs text-gray-200 mt-1">
                        {{ __('Lihat Foto') }}
                    </p>
                </div>

            </div>


            <!-- PEMANDANGAN -->
            <div class="relative rounded-xl overflow-hidden cursor-pointer group shadow"
                 onclick="openGallery('view')">

                <img src="{{ asset('umum/images/exam-image5.jpeg') }}"
                     alt="{{ __('Pemandangan') }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 text-white px-4 py-3">
                    <h3 class="font-semibold text-sm">
                        {{ __('Pemandangan') }}
                    </h3>
                    <p class="text-xs text-gray-200 mt-1">
                        {{ __('Lihat Foto') }}
                    </p>
                </div>

            </div>

        </div>


        <!-- DAFTAR FASILITAS -->
        <div class="mt-14">

            <h2 class="text-2xl font-bold text-gray-800 mb-8">
                {{ __('Fasilitas yang Tersedia') }}
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">


                <!-- FASILITAS KAMAR -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold flex items-center gap-2 mb-4 text-gray-800">
                        🛏️ {{ __('Fasilitas Kamar') }}
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">

                        @foreach(['Tempat tidur', 'Kamar mandi', 'Shower', 'Meja'] as $facility)
                            <li class="flex items-center gap-2">
                                <span class="text-green-600">✓</span>
                                {{ __($facility) }}
                            </li>
                        @endforeach

                    </ul>

                </div>


                <!-- FASILITAS PUBLIK -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold flex items-center gap-2 mb-4 text-gray-800">
                        🏡 {{ __('Fasilitas Publik') }}
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">

                        @foreach(['Area parkir', 'Area bersantai', 'Akses WiFi', 'Area luar ruangan'] as $facility)
                            <li class="flex items-center gap-2">
                                <span class="text-green-600">✓</span>
                                {{ __($facility) }}
                            </li>
                        @endforeach

                    </ul>

                </div>


                <!-- FASILITAS UMUM -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold flex items-center gap-2 mb-4 text-gray-800">
                        🏢 {{ __('Fasilitas Umum') }}
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">

                        @foreach(['Area bebas asap rokok', 'Area merokok', 'Area terbuka'] as $facility)
                            <li class="flex items-center gap-2">
                                <span class="text-green-600">✓</span>
                                {{ __($facility) }}
                            </li>
                        @endforeach

                    </ul>

                </div>


                <!-- MAKANAN DAN MINUMAN -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold flex items-center gap-2 mb-4 text-gray-800">
                        🍽️ {{ __('Makanan dan Minuman') }}
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">

                        @foreach(['Area makan', 'Fasilitas dapur'] as $facility)
                            <li class="flex items-center gap-2">
                                <span class="text-green-600">✓</span>
                                {{ __($facility) }}
                            </li>
                        @endforeach

                    </ul>

                </div>


                <!-- LAYANAN -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold flex items-center gap-2 mb-4 text-gray-800">
                        🤝 {{ __('Layanan') }}
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">

                        @foreach(['Layanan informasi', 'Bantuan customer'] as $facility)
                            <li class="flex items-center gap-2">
                                <span class="text-green-600">✓</span>
                                {{ __($facility) }}
                            </li>
                        @endforeach

                    </ul>

                </div>


                <!-- KEGIATAN -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold flex items-center gap-2 mb-4 text-gray-800">
                        🏔️ {{ __('Aktivitas dan Lingkungan') }}
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">

                        @foreach(['Menikmati pemandangan pegunungan', 'Bersantai di area villa'] as $facility)
                            <li class="flex items-center gap-2">
                                <span class="text-green-600">✓</span>
                                {{ __($facility) }}
                            </li>
                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    </section>

</main>


<!-- MODAL GALLERY -->
<div id="galleryModal"
     class="fixed inset-0 bg-black/90 hidden flex-col items-center justify-center z-50 p-4">

    <!-- TOMBOL CLOSE -->
    <button onclick="closeGallery()"
            class="absolute top-5 right-6 text-white text-3xl hover:text-gray-300"
            aria-label="{{ __('Tutup galeri') }}">
        &times;
    </button>


    <!-- JUDUL GALERI -->
    <h3 id="galleryTitle"
        class="text-white text-xl font-semibold mb-5">
        {{ __('Galeri Fasilitas') }}
    </h3>


    <!-- GAMBAR -->
    <div class="flex items-center justify-center relative w-full max-w-5xl">

        <button onclick="prevImage()"
                class="absolute left-0 z-10 text-white text-4xl px-3 hover:text-gray-300"
                aria-label="{{ __('Foto sebelumnya') }}">
            &#10094;
        </button>

        <img id="galleryImage"
             src=""
             alt="{{ __('Foto fasilitas') }}"
             class="max-h-[65vh] max-w-[80vw] object-contain rounded-lg shadow-lg">

        <button onclick="nextImage()"
                class="absolute right-0 z-10 text-white text-4xl px-3 hover:text-gray-300"
                aria-label="{{ __('Foto selanjutnya') }}">
            &#10095;
        </button>

    </div>


    <!-- CAPTION -->
    <p id="galleryCaption" class="text-white text-sm mt-4"></p>


    <!-- FILTER GALERI -->
    <div class="flex flex-wrap justify-center gap-2 mt-6">

        <button onclick="openGallery('allpicture')"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-600">
            {{ __('Semua Foto') }}
        </button>

        <button onclick="openGallery('bar')"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-600">
            {{ __('Area Villa') }}
        </button>

        <button onclick="openGallery('room')"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-600">
            {{ __('Kamar') }}
        </button>

        <button onclick="openGallery('meeting')"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-600">
            {{ __('Area Makan') }}
        </button>

        <button onclick="openGallery('gym')"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-600">
            {{ __('Area Bersantai') }}
        </button>

        <button onclick="openGallery('view')"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-600">
            {{ __('Pemandangan') }}
        </button>

    </div>

</div>


<!-- JAVASCRIPT GALLERY -->
<script>

    const galleryData = {

        bar: [
            {
                image: 'exam-image1.jpeg',
                caption: @json(__('Area Villa'))
            }
        ],

        room: [
            {
                image: 'exam-image2.jpeg',
                caption: @json(__('Fasilitas Kamar'))
            }
        ],

        meeting: [
            {
                image: 'exam-image3.jpeg',
                caption: @json(__('Area Makan'))
            }
        ],

        gym: [
            {
                image: 'exam-image4.jpeg',
                caption: @json(__('Area Bersantai'))
            }
        ],

        view: [
            {
                image: 'exam-image5.jpeg',
                caption: @json(__('Pemandangan'))
            }
        ]

    };


    const allGallery = [
        ...galleryData.bar,
        ...galleryData.room,
        ...galleryData.meeting,
        ...galleryData.gym,
        ...galleryData.view
    ];


    let currentGallery = [];
    let currentIndex = 0;


    function openGallery(category) {

        if (category === 'allpicture') {
            currentGallery = allGallery;
        } else {
            currentGallery = galleryData[category] || [];
        }

        if (currentGallery.length === 0) {
            return;
        }

        currentIndex = 0;

        document.getElementById('galleryModal').classList.remove('hidden');
        document.getElementById('galleryModal').classList.add('flex');

        showImage();

        document.body.style.overflow = 'hidden';

    }


    function showImage() {

        const image = currentGallery[currentIndex];

        document.getElementById('galleryImage').src =
            "{{ asset('umum/images') }}/" + image.image;

        document.getElementById('galleryCaption').textContent =
            image.caption;

        document.getElementById('galleryTitle').textContent =
            image.caption;

    }


    function nextImage() {

        if (currentGallery.length === 0) return;

        currentIndex = (currentIndex + 1) % currentGallery.length;

        showImage();

    }


    function prevImage() {

        if (currentGallery.length === 0) return;

        currentIndex =
            (currentIndex - 1 + currentGallery.length) % currentGallery.length;

        showImage();

    }


    function closeGallery() {

        document.getElementById('galleryModal').classList.add('hidden');
        document.getElementById('galleryModal').classList.remove('flex');

        document.getElementById('galleryImage').src = '';

        document.body.style.overflow = '';

    }


    // TUTUP MODAL DENGAN TOMBOL ESC
    document.addEventListener('keydown', function(event) {

        const modal = document.getElementById('galleryModal');

        if (modal.classList.contains('hidden')) return;

        if (event.key === 'Escape') {
            closeGallery();
        }

        if (event.key === 'ArrowRight') {
            nextImage();
        }

        if (event.key === 'ArrowLeft') {
            prevImage();
        }

    });

</script>

@include('layout.footer')
