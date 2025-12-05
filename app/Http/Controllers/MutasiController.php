<?php

namespace App\Http\Controllers;

use App\Models\Mutasi;
use App\Models\MutasiDetail;
use App\Models\Obat;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class MutasiController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $mutasi = Mutasi::with('user', 'details')->paginate(20);
        return view('admin.mutasi.index', compact('mutasi'));
    }

    public function create()
    {
        $obat = Obat::all();
        $gudang = ['Gudang A', 'Gudang B', 'Gudang Pusat'];
        return view('admin.mutasi.create', compact('obat', 'gudang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_mutasi' => 'required|unique:mutasi',
            'dari_gudang' => 'required|string',
            'ke_gudang' => 'required|string|different:dari_gudang',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.obat_id' => 'required|exists:obat,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            \DB::beginTransaction();

            // Create mutasi
            $mutasi = Mutasi::create([
                'no_mutasi' => $validated['no_mutasi'],
                'dari_gudang' => $validated['dari_gudang'],
                'ke_gudang' => $validated['ke_gudang'],
                'tanggal' => now()->toDateString(),
                'keterangan' => $validated['keterangan'],
                'user_id' => auth()->id(),
            ]);

            // Create details
            foreach ($validated['items'] as $item) {
                $obat = Obat::findOrFail($item['obat_id']);
                
                if ($obat->stok < $item['qty']) {
                    throw new \Exception("Stok {$obat->nama} tidak cukup untuk mutasi");
                }

                MutasiDetail::create([
                    'mutasi_id' => $mutasi->id,
                    'obat_id' => $item['obat_id'],
                    'qty' => $item['qty'],
                ]);
            }

            \DB::commit();
            $this->logActivity('CREATE_MUTASI', 'Membuat mutasi: ' . $validated['no_mutasi']);

            return redirect()->route('admin.mutasi.index')->with('success', 'Mutasi berhasil dibuat');

        } catch (\Exception $e) {
            \DB::rollback();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Mutasi $mutasi)
    {
        $mutasi->load('details.obat', 'user');
        return view('admin.mutasi.show', compact('mutasi'));
    }

    public function destroy(Mutasi $mutasi)
    {
        $mutasi->delete();
        $this->logActivity('DELETE_MUTASI', 'Menghapus mutasi: ' . $mutasi->no_mutasi);

        return redirect()->route('admin.mutasi.index')->with('success', 'Mutasi berhasil dihapus');
    }
}
