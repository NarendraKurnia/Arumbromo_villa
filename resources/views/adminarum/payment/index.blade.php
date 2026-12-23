<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manajemen Pembayaran</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Pembayaran</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <!-- Statistik -->
            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $stats['total'] }}</h3>
                            <p>Total Pembayaran</p>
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
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $stats['verified'] }}</h3>
                            <p>Terverifikasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $stats['rejected'] }}</h3>
                            <p>Ditolak</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Pembayaran -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Data Pembayaran</h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('adminarum.payment.index') }}" method="GET">
                        <div class="row mb-3">

                            <div class="col-md-5">
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Cari kode pembayaran, booking, atau transaksi..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cari
                                </button>

                                <a href="{{ route('adminarum.payment.index') }}" class="btn btn-secondary">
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
                                    <th>Kode Pembayaran</th>
                                    <th>Kode Booking</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Gateway</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th width="10%">Aksi</th>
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
                                            <span class="badge badge-info">
                                                {{ strtoupper($payment->gateway ?? '-') }}
                                            </span>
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
                                            @else
                                                <span class="badge badge-light">{{ $payment->status }}</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            {{ $payment->created_at ? date('d-m-Y H:i', strtotime($payment->created_at)) : '-' }}
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('adminarum.payment.show', $payment->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Belum ada data pembayaran.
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