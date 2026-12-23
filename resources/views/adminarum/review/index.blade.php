<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manajemen Review</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Manajemen Review</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Statistik -->
            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $stats['total'] }}</h3>
                            <p>Total Review</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-comments"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $stats['rating_5'] }}</h3>
                            <p>Review 5 Bintang</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $stats['rating_4'] }}</h3>
                            <p>Review 4 Bintang</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ number_format($stats['rata_rata'], 1) }} / 5</h3>
                            <p>Rata-rata Rating</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Review -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Data Review Pelanggan</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.review.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Review
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Pencarian -->
                    <form action="{{ route('adminarum.review.index') }}" method="GET">
                        <div class="row mb-3">

                            <div class="col-md-5">
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Cari nama pelanggan..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="rating" class="form-control">
                                    <option value="">Semua Rating</option>
                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}"
                                            {{ request('rating') == $i ? 'selected' : '' }}>
                                            {{ $i }} Bintang
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cari
                                </button>

                                <a href="{{ route('adminarum.review.index') }}" class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">

                            <thead class="text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Keterangan Review</th>
                                    <th width="15%">Rating</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($reviews as $review)
                                    <tr>

                                        <td class="text-center">
                                            {{ $reviews->firstItem() + $loop->index }}
                                        </td>

                                        <td>{{ $review->nama }}</td>

                                        <td>
                                            {{ \Illuminate\Support\Str::limit($review->keterangan, 100) }}
                                        </td>

                                        <td class="text-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-warning"></i>
                                                @endif
                                            @endfor
                                        </td>

                                        <td class="text-center">
                                            {{ date('d-m-Y', strtotime($review->created_at)) }}
                                        </td>

                                        <td class="text-center">

                                            <a href="{{ route('adminarum.review.show', $review->id_review) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('adminarum.review.edit', $review->id_review) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn btn-danger btn-sm"
                                                    data-toggle="modal"
                                                    data-target="#modalHapusReview{{ $review->id_review }}"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </td>
                                    </tr>

                                    <!-- Modal Hapus -->
                                    <div class="modal fade" id="modalHapusReview{{ $review->id_review }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title">Konfirmasi Hapus Review</h5>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    Apakah kamu yakin ingin menghapus review dari
                                                    <strong>{{ $review->nama }}</strong>?
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('adminarum.review.destroy', $review->id_review) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger">
                                                            Ya, Hapus
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada data review.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $reviews->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>