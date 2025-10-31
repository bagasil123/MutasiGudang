<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MutationRequest;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Warehouse;
use App\Models\Item;
use App\Models\MutationDetail;
use App\Models\menu;

class MutationRequestController extends Controller
{
    public function index()
    {
        $menus = menu::orderBy('urutan', 'asc')->get();
        $userWarehouseId = Auth::user()->warehouse_id;

        $mutations = MutationRequest::with(['sourceWarehouse', 'destinationWarehouse', 'requester'])
            ->where(function ($query) use ($userWarehouseId) {
                $query->where('source_warehouse_id', $userWarehouseId)
                      ->orWhere('destination_warehouse_id', $userWarehouseId);
            })
            ->latest('request_date')
            ->get();
    
        return view('MutasiGudang.index', compact('mutations', 'menus'));
    }

    public function show(MutationRequest $mutation)
    {
        abort_if(
            $mutation->source_warehouse_id != Auth::user()->warehouse_id &&
            $mutation->destination_warehouse_id != Auth::user()->warehouse_id,
            403
        );

        return view('MutasiGudang.show', compact('mutation'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('id', '!=', Auth::user()->warehouse_id)->get();
        
        $items = Item::orderBy('name')->get();

        return view('MutasiGudang.create', compact('warehouses', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'source_warehouse_id' => 'required|exists:warehouses,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($request->source_warehouse_id == Auth::user()->warehouse_id) {
            return redirect()->back()->with('error', 'Anda tidak bisa meminta barang dari gudang Anda sendiri.');
        }

        DB::beginTransaction();
        try {
            $mutation = MutationRequest::create([
                'request_number' => 'MUT-' . now()->format('YmdHis'),
                'source_warehouse_id' => $request->source_warehouse_id,
                'destination_warehouse_id' => Auth::user()->warehouse_id,
                'requester_id' => Auth::id(),
                'request_date' => now(),
                'status' => 'PENDING',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                MutationDetail::create([
                    'mutation_request_id' => $mutation->id,
                    'item_id' => $item['id'],
                    'quantity_requested' => $item['quantity'],
                ]);
            }

            DB::commit();
            return redirect()->route('mutasigudang.index')->with('success', 'Permintaan mutasi berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat permintaan: ' . $e->getMessage())->withInput();
        }
    }


    public function ship(MutationRequest $mutation)
    {
        abort_if($mutation->source_warehouse_id != Auth::user()->warehouse_id, 403, 'Anda tidak berhak mengirim dari gudang ini.');
        abort_if($mutation->status != 'PENDING', 422, 'Permintaan ini sudah diproses.');

        DB::beginTransaction();
        try {
            foreach ($mutation->details as $detail) {
                $stock = Stock::where('warehouse_id', $mutation->source_warehouse_id)
                              ->where('item_id', $detail->item_id)
                              ->first();

                if (!$stock || $stock->quantity < $detail->quantity_requested) {
                    throw new \Exception('Stok untuk item ' . $detail->item->name . ' tidak mencukupi.');
                }

                $stock->decrement('quantity', $detail->quantity_requested);

                $detail->update(['quantity_shipped' => $detail->quantity_requested]);
            }

            $mutation->update([
                'status' => 'SHIPPED',
                'approver_id' => Auth::id(),
                'shipped_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('mutasigudang.show', $mutation)->with('success', 'Barang berhasil dikirim.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengirim barang: ' . $e->getMessage());
        }
    }

    public function receive(MutationRequest $mutation)
    {
        abort_if($mutation->destination_warehouse_id != Auth::user()->warehouse_id, 403, 'Anda tidak berhak menerima di gudang ini.');
        abort_if($mutation->status != 'SHIPPED', 422, 'Barang ini belum dikirim atau sudah diterima.');

        DB::beginTransaction();
        try {
            foreach ($mutation->details as $detail) {
                $stock = Stock::firstOrCreate(
                    ['warehouse_id' => $mutation->destination_warehouse_id, 'item_id' => $detail->item_id],
                    ['quantity' => 0]
                );

                $stock->increment('quantity', $detail->quantity_shipped);

                $detail->update(['quantity_received' => $detail->quantity_shipped]);
            }

            $mutation->update([
                'status' => 'RECEIVED',
                'receiver_id' => Auth::id(),
                'received_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('mutasigudang.show', $mutation)->with('success', 'Barang berhasil diterima.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menerima barang: ' . $e->getMessage());
        }
    }

    public function cancel(MutationRequest $mutation)
    {
        abort_if($mutation->requester_id != Auth::id(), 403, 'Anda tidak berhak membatalkan permintaan ini.');

        abort_if($mutation->status != 'PENDING', 422, 'Permintaan ini tidak dapat dibatalkan karena sudah diproses.');

        try {
            $mutation->update(['status' => 'CANCELLED']);
            return redirect()->route('mutasigudang.show', $mutation)->with('success', 'Permintaan mutasi berhasil dibatalkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan permintaan: ' . $e->getMessage());
        }
    }
}