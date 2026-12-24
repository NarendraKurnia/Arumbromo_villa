
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Manajemen Metode Pembayaran</h4>
            <p class="text-muted mb-0">
                Kelola rekening dan metode pembayaran pelanggan.
            </p>
        </div>

        <a href="{{ route('adminarum.payment_methods.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Metode
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalMetode }}</h3>
                    <p>Total Metode Pembayaran</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $metodeAktif }}</h3>
                    <p>Metode Aktif</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $metodeNonaktif }}</h3>
                    <p>Metode Nonaktif</p>
                </div>
                <div class="icon">
                    <i class="fas fa-ban"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Metode Pembayaran</h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th width="5%">No</th>
                        <th>Metode Pembayaran</th>
                        <th>Informasi Rekening</th>
                        <th>QR Code</th>
                        <th>Status</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($paymentMethods as $item)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <strong>{{ $item->name }}</strong>

                                @if($item->bank_name)
                                    <br>
                                    <small class="text-muted">
                                        {{ $item->bank_name }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                @if($item->account_number)
                                    <strong>
                                        {{ $item->account_number }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        a.n. {{ $item->account_name }}
                                    </small>
                                @else
                                    <span class="text-muted">
                                        Tidak ada informasi rekening
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($item->qr_image)
                                    <img
                                        src="{{ asset('storage/' . $item->qr_image) }}"
                                        alt="QR {{ $item->name }}"
                                        width="65"
                                        class="img-thumbnail">
                                @else
                                    <span class="text-muted">
                                        Tidak tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($item->status == 'active')
                                    <span class="badge badge-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">

                                <a href="{{ route('adminarum.payment_methods.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form
                                    action="{{ route('adminarum.payment_methods.destroy', $item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus metode pembayaran ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Belum ada metode pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
