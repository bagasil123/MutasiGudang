<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\menu;
use App\Models\MutationDetail;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function overview()
    {
        $menus = menu::orderBy('urutan', 'asc')->get();
        $warehouses = Warehouse::with('stocks.item')->get();

        $items = Item::orderBy('name')->get();
        $totalStocks = DB::table('stocks')
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id');

        $inTransitStocks = DB::table('mutation_details')
            ->join('mutation_requests', 'mutation_details.mutation_request_id', '=', 'mutation_requests.id')
            ->where('mutation_requests.status', '=', 'SHIPPED')
            ->select('mutation_details.item_id', DB::raw('SUM(mutation_details.quantity_shipped) as in_transit_quantity'))
            ->groupBy('mutation_details.item_id')
            ->pluck('in_transit_quantity', 'item_id');


        return view('stocks.overview', compact(
            'menus',
            'warehouses',
            'items',
            'totalStocks',
            'inTransitStocks'
        ));
    }
}