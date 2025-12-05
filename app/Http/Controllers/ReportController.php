<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Admin Reports
    public function index()
    {
        return view('admin.reports.index');
    }

    public function penjualan(Request $request)
    {
        $query = Penjualan::with('user', 'details');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $penjualan = $query->paginate(50);
        $total = $query->sum('total');

        return view('admin.reports.penjualan', compact('penjualan', 'total'));
    }

    public function stok()
    {
        $obat = Obat::all();
        $lowStock = $obat->filter(fn($o) => $o->stok <= $o->min_stok);

        return view('admin.reports.stok', [
            'obat' => $obat,
            'lowStock' => $lowStock,
        ]);
    }

    public function keuangan(Request $request)
    {
        $startDate = $request->tanggal_dari ? Carbon::parse($request->tanggal_dari) : Carbon::now()->startOfMonth();
        $endDate = $request->tanggal_sampai ? Carbon::parse($request->tanggal_sampai) : Carbon::now()->endOfMonth();

        $penjualan = Penjualan::whereBetween('tanggal', [$startDate, $endDate])->get();

        $totalPenjualan = $penjualan->sum('total');
        
        $totalBeaModifikasi = $penjualan->reduce(function($carry, $item) {
            $beaModifikasi = $item->details->sum(function($detail) {
                if (!$detail->obat) return 0;
                return ($detail->harga - $detail->obat->harga_beli) * $detail->qty;
            });
            return $carry + $beaModifikasi;
        }, 0);

        $data = [
            'penjualan' => $penjualan,
            'totalPenjualan' => $totalPenjualan,
            'totalBeaModifikasi' => $totalBeaModifikasi,
            'totalHpp' => $penjualan->reduce(function($carry, $item) {
                return $carry + $item->details->sum(function($d) {
                    if (!$d->obat) return 0;
                    return $d->obat->harga_beli * $d->qty;
                });
            }, 0),
        ];

        return view('admin.reports.keuangan', $data);
    }

    // Kasir Reports
    public function indexKasir()
    {
        return view('kasir.reports.index');
    }

    public function penjualanKasir(Request $request)
    {
        $userId = auth()->id();
        $query = Penjualan::where('user_id', $userId)->with('details');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $penjualan = $query->paginate(50);
        $total = $query->sum('total');

        return view('kasir.reports.penjualan', compact('penjualan', 'total'));
    }

    // Export functionality (PDF)
    public function exportPdf(Request $request)
    {
        $query = Penjualan::with('user', 'details');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $penjualan = $query->get();
        $total = $penjualan->sum('total');

        // If mPDF is installed
        if (class_exists('\\Mpdf\\Mpdf')) {
            $html = view('admin.reports.pdf.penjualan', compact('penjualan', 'total'))->render();
            $mpdf = new \Mpdf\Mpdf();
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('', 'S'), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="laporan_penjualan.pdf"'
            ]);
        }

        // If Dompdf is available (barryvdh/laravel-dompdf)
        if (class_exists('Dompdf\\Dompdf') || class_exists('Barryvdh\\DomPDF\\Facade')) {
            $html = view('admin.reports.pdf.penjualan', compact('penjualan', 'total'))->render();
            if (class_exists('Barryvdh\\DomPDF\\Facade')) {
                $pdf = \Barryvdh\DomPDF\Facade::loadHTML($html);
                return $pdf->download('laporan_penjualan.pdf');
            }
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->render();
            return response($dompdf->stream('laporan_penjualan.pdf', ['Attachment' => 1]));
        }

        return response()->json([
            'message' => 'PDF export requires mpdf or dompdf. Install one with: composer require mpdf/mpdf OR composer require barryvdh/laravel-dompdf'
        ], 400);
    }

    public function exportExcel(Request $request)
    {
        // This would require additional package installation
        return response()->json(['message' => 'Excel export requires maatwebsite/excel package']);
    }

    public function exportPdfKasir(Request $request)
    {
        $userId = auth()->id();
        $query = Penjualan::where('user_id', $userId)->with('user', 'details');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $penjualan = $query->get();
        $total = $penjualan->sum('total');

        if (class_exists('\\Mpdf\\Mpdf')) {
            $html = view('admin.reports.pdf.penjualan', compact('penjualan', 'total'))->render();
            $mpdf = new \Mpdf\Mpdf();
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('', 'S'), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="laporan_penjualan_kasir.pdf"'
            ]);
        }

        if (class_exists('Dompdf\\Dompdf') || class_exists('Barryvdh\\DomPDF\\Facade')) {
            $html = view('admin.reports.pdf.penjualan', compact('penjualan', 'total'))->render();
            if (class_exists('Barryvdh\\DomPDF\\Facade')) {
                $pdf = \Barryvdh\DomPDF\Facade::loadHTML($html);
                return $pdf->download('laporan_penjualan_kasir.pdf');
            }
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->render();
            return response($dompdf->stream('laporan_penjualan_kasir.pdf', ['Attachment' => 1]));
        }

        return response()->json([
            'message' => 'PDF export requires mpdf or dompdf. Install one with: composer require mpdf/mpdf OR composer require barryvdh/laravel-dompdf'
        ], 400);
    }

    public function exportExcelKasir(Request $request)
    {
        return response()->json(['message' => 'Excel export requires maatwebsite/excel package']);
    }
}
