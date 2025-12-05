<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->kasirDashboard();
        }
    }

    private function adminDashboard()
    {
        $today = Carbon::now()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $data = [
            'title' => 'Dashboard Admin',
            'totalPenjualanHariIni' => Penjualan::whereDate('tanggal', $today)->sum('total'),
            'totalPenjualanBulanIni' => Penjualan::whereBetween('tanggal', [$startOfMonth, $endOfMonth])->sum('total'),
            'totalObat' => Obat::count(),
            'obatLowStock' => Obat::lowStock()->count(),
            'obatExpired' => Obat::expired()->count(),
            'totalUser' => User::count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'kasirCount' => User::where('role', 'kasir')->count(),
            'penjualanHariIni' => Penjualan::whereDate('tanggal', $today)->count(),
            'obatPopulerHariIni' => $this->getObatPopuler($today),
            'chartDataPenjualan' => $this->getChartDataPenjualan(),
        ];

        return view('dashboard.admin', $data);
    }

    private function kasirDashboard()
    {
        $today = Carbon::now()->toDateString();
        $userId = auth()->id();

        $data = [
            'title' => 'Dashboard Kasir',
            'totalPenjualanHariIni' => Penjualan::where('user_id', $userId)->whereDate('tanggal', $today)->sum('total'),
            'penjualanHariIni' => Penjualan::where('user_id', $userId)->whereDate('tanggal', $today)->count(),
            'obatPopulerHariIni' => $this->getObatPopulerKasir($userId, $today),
            'obatLowStock' => Obat::lowStock()->count(),
        ];

        return view('dashboard.kasir', $data);
    }

    private function getObatPopuler($date)
    {
        return \DB::table('penjualan_detail as pd')
            ->selectRaw('o.nama, COUNT(pd.id) as jumlah_terjual, SUM(pd.qty) as qty')
            ->join('penjualan as p', 'pd.penjualan_id', '=', 'p.id')
            ->join('obat as o', 'pd.obat_id', '=', 'o.id')
            ->whereDate('p.tanggal', $date)
            ->groupBy('pd.obat_id', 'o.nama')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();
    }

    private function getObatPopulerKasir($userId, $date)
    {
        return \DB::table('penjualan_detail as pd')
            ->selectRaw('o.nama, COUNT(pd.id) as jumlah_terjual, SUM(pd.qty) as qty')
            ->join('penjualan as p', 'pd.penjualan_id', '=', 'p.id')
            ->join('obat as o', 'pd.obat_id', '=', 'o.id')
            ->where('p.user_id', $userId)
            ->whereDate('p.tanggal', $date)
            ->groupBy('pd.obat_id', 'o.nama')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();
    }

    private function getChartDataPenjualan()
    {
        $last7Days = collect(range(0, 6))->map(function ($i) {
            return Carbon::now()->subDays($i)->toDateString();
        })->reverse();

        $data = [];
        foreach ($last7Days as $date) {
            $total = Penjualan::whereDate('tanggal', $date)->sum('total');
            $data[] = $total;
        }

        return [
            'labels' => $last7Days->map(fn($date) => Carbon::parse($date)->format('d M'))->toArray(),
            'data' => $data,
        ];
    }
}
