<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Obat;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    use LogsActivity;

    // Admin view all sales
    public function indexAdmin()
    {
        $penjualan = Penjualan::with('user')->paginate(20);
        return view('admin.penjualan.index', compact('penjualan'));
    }

    // Kasir view own sales today
    public function indexKasir()
    {
        $today = Carbon::now()->toDateString();
        $userId = auth()->id();
        $penjualan = Penjualan::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->paginate(20);
        return view('kasir.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $obat = Obat::where('stok', '>', 0)->get();
        return view('kasir.penjualan.create', compact('obat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_transaksi' => 'required|unique:penjualan',
            'customer' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.obat_id' => 'required|exists:obat,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            \DB::beginTransaction();

            $total = 0;
            $details = [];

            foreach ($validated['items'] as $item) {
                $obat = Obat::findOrFail($item['obat_id']);
                
                if ($obat->stok < $item['qty']) {
                    throw new \Exception("Stok {$obat->nama} tidak cukup");
                }

                $subtotal = $obat->harga_jual * $item['qty'];
                $total += $subtotal;

                $details[] = [
                    'obat_id' => $item['obat_id'],
                    'qty' => $item['qty'],
                    'harga' => $obat->harga_jual,
                    'subtotal' => $subtotal,
                ];

                // Update stok
                $obat->decrement('stok', $item['qty']);
            }

            // Create penjualan
            $penjualan = Penjualan::create([
                'no_transaksi' => $validated['no_transaksi'],
                'tanggal' => now()->toDateString(),
                'customer' => $validated['customer'],
                'total' => $total,
                'user_id' => auth()->id(),
            ]);

            // Create details
            foreach ($details as $detail) {
                $detail['penjualan_id'] = $penjualan->id;
                PenjualanDetail::create($detail);
            }

            \DB::commit();
            $this->logActivity('CREATE_PENJUALAN', 'Membuat transaksi: ' . $validated['no_transaksi']);

            return redirect()->route('kasir.penjualan.show', $penjualan)->with('success', 'Penjualan berhasil dibuat');

        } catch (\Exception $e) {
            \DB::rollback();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        
        // Jika kasir, hanya bisa lihat penjualan sendiri
        if (auth()->user()->isKasir()) {
            if ($penjualan->user_id !== auth()->id()) {
                abort(403, 'Anda hanya bisa lihat penjualan sendiri');
            }
        }
        // Admin bisa lihat semua penjualan

        $penjualan->load('details.obat', 'user');
        return view('penjualan.show', compact('penjualan'));
    }

    public function print($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        
        // Jika kasir, hanya bisa print penjualan sendiri
        if (auth()->user()->isKasir()) {
            if ($penjualan->user_id !== auth()->id()) {
                abort(403, 'Anda hanya bisa print penjualan sendiri');
            }
        }
        // Admin bisa print semua penjualan

        $penjualan->load('details.obat', 'user');
        return view('penjualan.print', compact('penjualan'));
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        $this->logActivity('DELETE_PENJUALAN', 'Menghapus transaksi: ' . $penjualan->no_transaksi);

        return redirect()->route('admin.penjualan.indexAdmin')->with('success', 'Penjualan berhasil dihapus');
    }
}
