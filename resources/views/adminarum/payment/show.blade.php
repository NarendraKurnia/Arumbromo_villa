<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Pembayaran</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.payment.index') }}">Pembayaran</a>
                        </li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Informasi Pembayaran</h3>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">
                            <h5 class="text-primary">Informasi Pembayaran</h5>

                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Kode Pembayaran</th>
                                    <td>{{ $payment->payment_code }}</td>
                                </tr>
                                <tr>
                                    <th>Kode Booking</th>
                                    <td>{{ $payment->booking_code ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Gateway</th>
                                    <td>{{ strtoupper($payment->gateway ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>{{ $payment->payment_method_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nominal</th>
                                    <td>
                                        <strong>
                                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status Pembayaran</th>
                                    <td>
                                        @if($payment->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($payment->status == 'verified')
                                            <span class="badge badge-success">Verified</span>
                                        @elseif($payment->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @elseif($payment->status == 'refunded')
                                            <span class="badge badge-secondary">Refunded</span>
                                        @else
                                            {{ $payment->status ?? '-' }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <td>
                                        {{ $payment->payment_date ? date('d-m-Y H:i', strtotime($payment->payment_date)) : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>
                                        {{ $payment->created_at ? date('d-m-Y H:i', strtotime($payment->created_at)) : '-' }}
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-primary">Informasi Booking</h5>

                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Kode Booking</th>
                                    <td>{{ $payment->booking_code ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Check In</th>
                                    <td>{{ $payment->check_in ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Check Out</th>
                                    <td>{{ $payment->check_out ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Total Tamu</th>
                                    <td>{{ $payment->total_guests ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Total Malam</th>
                                    <td>{{ $payment->total_nights ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Total Booking</th>
                                    <td>
                                        Rp {{ number_format($payment->booking_total_amount ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status Booking</th>
                                    <td>{{ ucfirst($payment->booking_status ?? '-') }}</td>
                                </tr>
                            </table>
                        </div>

                    </div>

                    <hr>

                    <h5 class="text-primary">Informasi Transaksi Midtrans</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="25%">Midtrans Order ID</th>
                                <td>{{ $payment->midtrans_order_id ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Transaction ID</th>
                                <td>{{ $payment->transaction_id ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Transaction Status</th>
                                <td>{{ $payment->transaction_status ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Payment Type</th>
                                <td>{{ $payment->payment_type ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Fraud Status</th>
                                <td>{{ $payment->fraud_status ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Transaction Time</th>
                                <td>{{ $payment->transaction_time ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Settlement Time</th>
                                <td>{{ $payment->settlement_time ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Expiry Time</th>
                                <td>{{ $payment->expiry_time ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Redirect URL</th>
                                <td>
                                    @if($payment->redirect_url)
                                        <a href="{{ $payment->redirect_url }}" target="_blank">
                                            Buka Halaman Pembayaran
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <hr>

                    <h5 class="text-primary">Informasi Verifikasi Admin</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="25%">ID Admin Verifikasi</th>
                            <td>{{ $payment->verified_by ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Verifikasi</th>
                            <td>{{ $payment->verified_at ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Catatan Admin</th>
                            <td>{{ $payment->admin_note ?? '-' }}</td>
                        </tr>
                    </table>

                    @if(!empty($payment->proof_image))
                        <hr>
                        <h5 class="text-primary">Bukti Pembayaran</h5>
                        <p>{{ $payment->proof_image }}</p>
                    @endif

                    <hr>

                    <h5 class="text-primary">Response Payload Midtrans</h5>

                    @if(!empty($payment->response_payload))
                        <pre class="bg-light p-3">{{ json_encode($payment->response_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    @else
                        <p class="text-muted">Belum ada response payload.</p>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('adminarum.payment.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>