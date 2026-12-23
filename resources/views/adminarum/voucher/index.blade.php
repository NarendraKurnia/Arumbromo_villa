<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('adminarum.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Voucher</li>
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

            <div class="row">

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalVoucher }}</h3>
                            <p>Total Voucher</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $voucherAktif }}</h3>
                            <p>Voucher Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $voucherTidakAktif }}</h3>
                            <p>Voucher Tidak Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Voucher</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.voucher.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Voucher
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ route('adminarum.voucher.index') }}" method="GET">
                        <div class="row mb-3">

                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari kode atau nama voucher..."
                                    value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i> Cari
                                </button>

                                <a href="{{ route('adminarum.voucher.index') }}" class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Voucher</th>
                                    <th>Nama Voucher</th>
                                    <th>Diskon</th>
                                    <th>Penggunaan</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                    <th width="17%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($vouchers as $voucher)
                                    <tr>
                                        <td class="text-center">
                                            {{ $vouchers->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $voucher->code }}</strong>
                                        </td>

                                        <td>{{ $voucher->name }}</td>

                                        <td class="text-center">
                                            @if($voucher->discount_type == 'percentage')
                                                {{ number_format($voucher->discount_value, 0, ',', '.') }}%
                                            @else
                                                Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            {{ $voucher->used_count ?? 0 }}
                                            /
                                            {{ $voucher->usage_limit ?? 'Tidak terbatas' }}
                                        </td>

                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($voucher->start_date)->format('d/m/Y') }}
                                            <br>
                                            s/d
                                            <br>
                                            {{ \Carbon\Carbon::parse($voucher->end_date)->format('d/m/Y') }}
                                        </td>

                                        <td class="text-center">
                                            @if($voucher->status == 'active')
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-danger">Tidak Aktif</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('adminarum.voucher.show', $voucher->id) }}"
                                                class="btn btn-info btn-sm" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('adminarum.voucher.edit', $voucher->id) }}"
                                                class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button" class="btn btn-danger btn-sm"
                                                data-toggle="modal"
                                                data-target="#modalHapusVoucher{{ $voucher->id }}"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalHapusVoucher{{ $voucher->id }}">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title">Konfirmasi Hapus Voucher</h5>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus voucher
                                                    <strong>{{ $voucher->code }}</strong>?
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('adminarum.voucher.destroy', $voucher->id) }}"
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
                                        <td colspan="8" class="text-center">
                                            Belum ada data voucher.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $vouchers->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>