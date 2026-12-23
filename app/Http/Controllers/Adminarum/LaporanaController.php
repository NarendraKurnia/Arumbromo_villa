<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use App\Exports\LaporanTransaksiExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanaController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('payments.created_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('payments.created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('payments.created_at', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('payments.created_at', $request->tahun);
        }

        if ($request->filled('status')) {
            $query->where('payments.status', $request->status);
        }

        return $query;
    }

    private function validateFilters(Request $request)
    {
        return $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2000,2100',
            'status' => 'nullable|in:pending,verified,rejected,refunded',
        ]);
    }

    public function index(Request $request)
    {
        $title = 'Laporan Transaksi';

        $this->validateFilters($request);

        $query = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->leftJoin('payment_methods', 'payments.payment_method_id', '=', 'payment_methods.id')
            ->select(
                'payments.*',
                'bookings.booking_code',
                'payment_methods.name as payment_method_name'
            );

        $this->applyFilters($query, $request);

        $payments = $query
            ->orderByDesc('payments.id')
            ->paginate(10)
            ->withQueryString();

        $statQuery = DB::table('payments');

        $this->applyFilters($statQuery, $request);

        $stats = [
            'total' => (clone $statQuery)->count(),
            'nominal' => (clone $statQuery)
                ->where('status', 'verified')
                ->sum('amount'),
            'pending' => (clone $statQuery)->where('status', 'pending')->count(),
            'verified' => (clone $statQuery)->where('status', 'verified')->count(),
            'rejected' => (clone $statQuery)->where('status', 'rejected')->count(),
            'refunded' => (clone $statQuery)->where('status', 'refunded')->count(),
        ];

        $content = 'adminarum.laporan.index';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'payments',
            'stats'
        ));
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->validateFilters($request);

        $namaFile = 'Laporan_Transaksi_' . date('Ymd_His') . '.xlsx';

        return Excel::download(
            new LaporanTransaksiExport($filters),
            $namaFile
        );
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->validateFilters($request);

        $query = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->leftJoin('payment_methods', 'payments.payment_method_id', '=', 'payment_methods.id')
            ->select(
                'payments.*',
                'bookings.booking_code',
                'payment_methods.name as payment_method_name'
            );

        $this->applyFilters($query, $request);

        $payments = $query
            ->orderByDesc('payments.created_at')
            ->get();

        $totalNominal = $payments
            ->where('status', 'verified')
            ->sum('amount');

        $pdf = Pdf::loadView('adminarum.laporan.pdf', compact(
            'payments',
            'totalNominal',
            'filters'
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan_Transaksi_' . date('Ymd_His') . '.pdf'
        );
    }
}