<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.voucher.index') }}">Voucher</a>
                        </li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-info">

                <div class="card-header">
                    <h3 class="card-title">Informasi Voucher</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.voucher.edit', $voucher->id) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit Voucher
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Kode Voucher</th>
                                    <td><strong>{{ $voucher->code }}</strong></td>
                                </tr>

                                <tr>
                                    <th>Nama Voucher</th>
                                    <td>{{ $voucher->name }}</td>
                                </tr>

                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $voucher->description ?: '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($voucher->status == 'active')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Jenis Diskon</th>
                                    <td>
                                        {{ $voucher->discount_type == 'percentage' ? 'Persentase' : 'Nominal Tetap' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Nilai Diskon</th>
                                    <td>
                                        @if($voucher->discount_type == 'percentage')
                                            {{ number_format($voucher->discount_value, 0, ',', '.') }}%
                                        @else
                                            Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Maksimal Diskon</th>
                                    <td>
                                        @if($voucher->max_discount !== null)
                                            Rp {{ number_format($voucher->max_discount, 0, ',', '.') }}
                                        @else
                                            Tidak dibatasi
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Minimal Booking</th>
                                    <td>
                                        Rp {{ number_format($voucher->min_booking_amount, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Batas Penggunaan</th>
                                    <td>{{ $voucher->usage_limit ?? 'Tidak terbatas' }}</td>
                                </tr>

                                <tr>
                                    <th>Telah Digunakan</th>
                                    <td>{{ $voucher->used_count ?? 0 }} kali</td>
                                </tr>

                                <tr>
                                    <th>Batas Per User</th>
                                    <td>{{ $voucher->usage_per_user ?? 1 }} kali</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Mulai</th>
                                    <td>
                                        {{ \Carbon\Carbon::parse($voucher->start_date)->format('d-m-Y H:i') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Berakhir</th>
                                    <td>
                                        {{ \Carbon\Carbon::parse($voucher->end_date)->format('d-m-Y H:i') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>
                                        {{ $voucher->created_at ? \Carbon\Carbon::parse($voucher->created_at)->format('d-m-Y H:i') : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Diperbarui Pada</th>
                                    <td>
                                        {{ $voucher->updated_at ? \Carbon\Carbon::parse($voucher->updated_at)->format('d-m-Y H:i') : '-' }}
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>

                </div>

                <div class="card-footer">
                    <a href="{{ route('adminarum.voucher.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </div>

        </div>
    </section>

</div>