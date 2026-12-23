<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanTransaksiExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    protected $no = 0;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    /**
     * Mengambil data transaksi dari database.
     */
    public function collection(): Collection
    {
        $query = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->leftJoin('payment_methods', 'payments.payment_method_id', '=', 'payment_methods.id')
            ->select(
                'payments.payment_code',
                'bookings.booking_code',
                'payment_methods.name as payment_method_name',
                'payments.gateway',
                'payments.amount',
                'payments.status',
                'payments.created_at',
                'payments.payment_date',
                'payments.transaction_id'
            );

        $this->applyFilters($query);

        return $query
            ->orderByDesc('payments.created_at')
            ->get();
    }

    /**
     * Heading atau judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'No',
            'Kode Pembayaran',
            'Kode Booking',
            'Metode Pembayaran',
            'Gateway',
            'Nominal',
            'Status',
            'Tanggal Dibuat',
            'Tanggal Pembayaran',
            'Transaction ID',
        ];
    }

    /**
     * Mengatur data setiap baris Excel.
     */
    public function map($payment): array
    {
        $this->no++;

        return [
            $this->no,
            $payment->payment_code,
            $payment->booking_code ?? '-',
            $payment->payment_method_name ?? '-',
            strtoupper($payment->gateway ?? '-'),
            $payment->amount,
            ucfirst($payment->status ?? '-'),
            $payment->created_at ?? '-',
            $payment->payment_date ?? '-',
            $payment->transaction_id ?? '-',
        ];
    }

    /**
     * Mengatur tampilan heading Excel.
     */
    public function styles(Worksheet $sheet): ?array
{
    return [
        1 => [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => 'center'],
        ],
    ];
}

    /**
     * Filter data laporan transaksi.
     */
    private function applyFilters($query)
    {
        if (!empty($this->filters['tanggal_awal'])) {
            $query->whereDate(
                'payments.created_at',
                '>=',
                $this->filters['tanggal_awal']
            );
        }

        if (!empty($this->filters['tanggal_akhir'])) {
            $query->whereDate(
                'payments.created_at',
                '<=',
                $this->filters['tanggal_akhir']
            );
        }

        if (!empty($this->filters['bulan'])) {
            $query->whereMonth(
                'payments.created_at',
                $this->filters['bulan']
            );
        }

        if (!empty($this->filters['tahun'])) {
            $query->whereYear(
                'payments.created_at',
                $this->filters['tahun']
            );
        }

        if (!empty($this->filters['status'])) {
            $query->where(
                'payments.status',
                $this->filters['status']
            );
        }
    }
}
