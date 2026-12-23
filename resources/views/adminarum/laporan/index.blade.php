<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Laporan Transaksi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Laporan Transaksi</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Statistik -->
            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $stats['total'] }}</h3>
                            <p>Total Transaksi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>Rp {{ number_format($stats['nominal'], 0, ',', '.') }}</h3>
                            <p>Total Pembayaran Terverifikasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $stats['pending'] }}</h3>
                            <p>Menunggu Pembayaran</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $stats['rejected'] }}</h3>
                            <p>Pembayaran Ditolak</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Filter -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filter Laporan</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('adminarum.laporan.index') }}" method="GET">
                        <div class="row">

                            <div class="col-md-2">
                                <label>Tanggal Awal</label>
                                <input type="date"
                                       name="tanggal_awal"
                                       class="form-control"
                                       value="{{ request('tanggal_awal') }}">
                            </div>

                            <div class="col-md-2">
                                <label>Tanggal Akhir</label>
                                <input type="date"
                                       name="tanggal_akhir"
                                       class="form-control"
                                       value="{{ request('tanggal_akhir') }}">
                            </div>

                            <div class="col-md-2">
                                <label>Bulan</label>
                                <select name="bulan" class="form-control">
                                    <option value="">Semua Bulan</option>
                                    @foreach(range(1, 12) as $bulan)
                                        <option value="{{ $bulan }}"
                                            {{ request('bulan') == $bulan ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label>Tahun</label>
                                <select name="tahun" class="form-control">
                                    <option value="">Semua Tahun</option>
                                    @foreach(range(date('Y'), 2020) as $tahun)
                                        <option value="{{ $tahun }}"
                                            {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                            {{ $tahun }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label>Status Pembayaran</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>

                                    <a href="{{ route('adminarum.laporan.index') }}"
                                       class="btn btn-secondary">
                                        Reset
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Laporan -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Riwayat Transaksi Pembayaran</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.laporan.pdf', request()->query()) }}"
                           class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>

                        <a href="{{ route('adminarum.laporan.excel', request()->query()) }}"
                           class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Pembayaran</th>
                                    <th>Kode Booking</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Gateway</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td class="text-center">
                                            {{ $payments->firstItem() + $loop->index }}
                                        </td>

                                        <td>{{ $payment->payment_code }}</td>

                                        <td>{{ $payment->booking_code ?? '-' }}</td>

                                        <td>{{ $payment->payment_method_name ?? '-' }}</td>

                                        <td class="text-center">
                                            {{ strtoupper($payment->gateway ?? '-') }}
                                        </td>

                                        <td class="text-right">
                                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center">
                                            @if($payment->status == 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($payment->status == 'verified')
                                                <span class="badge badge-success">Verified</span>
                                            @elseif($payment->status == 'rejected')
                                                <span class="badge badge-danger">Rejected</span>
                                            @elseif($payment->status == 'refunded')
                                                <span class="badge badge-secondary">Refunded</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            {{ $payment->created_at ? date('d-m-Y H:i', strtotime($payment->created_at)) : '-' }}
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('adminarum.payment.show', $payment->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail Pembayaran">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Tidak ada transaksi yang ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $payments->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>