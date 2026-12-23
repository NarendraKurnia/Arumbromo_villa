<!DOCTYPE html>

<html> 
    <head>     
        <meta charset="utf-8">     
        <title>Laporan Transaksi Arum Bromo Villas</title>
<style>
    body {
        font-family: sans-serif;
        font-size: 10px;
    }

    h2, p {
        text-align: center;
        margin: 5px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #000;
        padding: 6px;
    }

    th {
        text-align: center;
        background-color: #eeeeee;
    }

    .right {
        text-align: right;
    }

    .center {
        text-align: center;
    }

    .summary {
        margin-top: 15px;
    }
</style>

</head> <body>

<h2>ARUM BROMO VILLAS</h2>
<h2>LAPORAN TRANSAKSI PEMBAYARAN</h2>

<p>
    Dicetak pada: {{ date('d-m-Y H:i:s') }}
</p>

<div class="summary">
    <strong>Filter Laporan:</strong>

    @if(!empty($filters['tanggal_awal']))
        Tanggal awal: {{ $filters['tanggal_awal'] }} |
    @endif

    @if(!empty($filters['tanggal_akhir']))
        Tanggal akhir: {{ $filters['tanggal_akhir'] }} |
    @endif

    @if(!empty($filters['bulan']))
        Bulan: {{ $filters['bulan'] }} |
    @endif

    @if(!empty($filters['tahun']))
        Tahun: {{ $filters['tahun'] }} |
    @endif

    Status: {{ $filters['status'] ?? 'Semua Status' }}
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Pembayaran</th>
            <th>Kode Booking</th>
            <th>Metode Pembayaran</th>
            <th>Gateway</th>
            <th>Nominal</th>
            <th>Status</th>
            <th>Tanggal Dibuat</th>
            <th>Tanggal Pembayaran</th>
        </tr>
    </thead>

    <tbody>
        @forelse($payments as $index => $payment)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td>{{ $payment->payment_code }}</td>
                <td>{{ $payment->booking_code ?? '-' }}</td>
                <td>{{ $payment->payment_method_name ?? '-' }}</td>
                <td class="center">{{ strtoupper($payment->gateway ?? '-') }}</td>
                <td class="right">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>
                <td class="center">{{ ucfirst($payment->status ?? '-') }}</td>
                <td class="center">{{ $payment->created_at ?? '-' }}</td>
                <td class="center">{{ $payment->payment_date ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="center">
                    Tidak ada data transaksi.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="summary">
    <strong>Total Pembayaran Terverifikasi:</strong>
    Rp {{ number_format($totalNominal, 0, ',', '.') }}
</div>


</body> 
</html>
