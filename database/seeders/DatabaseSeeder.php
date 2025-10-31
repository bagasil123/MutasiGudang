<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Models\Item;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {


        DB::table('menu')->insert([
            [
                'nama_menu' => 'Dashboard',
                'route' => 'dashboard',
                'icon' => 'fas fa-tachometer-alt',
                'urutan' => 1,
            ],
            [
                'nama_menu' => 'Pembelian',
                'route' => 'pembelian',
                'icon' => 'fas fa-shopping-cart',
                'urutan' => 2,
            ],
            [
                'nama_menu' => 'Penjualan',
                'route' => 'penjualan',
                'icon' => 'fas fa-cash-register',
                'urutan' => 3,
            ],
            [
                'nama_menu' => 'Retur',
                'route' => 'retur',
                'icon' => 'fas fa-undo-alt',
                'urutan' => 4,
            ],
            [
                'nama_menu' => 'Akuntansi',
                'route' => 'akuntansi',
                'icon' => 'fas fa-file-invoice-dollar',
                'urutan' => 5,
            ],
            [
                'nama_menu' => 'Mutasi Gudang',
                'route' => 'mutasigudang',
                'icon' => 'fas fa-exchange-alt',
                'urutan' => 6,
            ],
        ]);

        $gudang1 = Warehouse::create(['name' => 'Gudang Pusat', 'location' => 'Jakarta']);
        $gudang2 = Warehouse::create(['name' => 'Gudang Cabang Barat', 'location' => 'Tangerang']);
        $gudang3 = Warehouse::create(['name' => 'Gudang Cabang Timur', 'location' => 'Bekasi']);
        
        User::create(['name' => 'Admin Gudang Pusat', 'email' => 'gudang1@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang1->id]);
        User::create(['name' => 'Admin Gudang Barat', 'email' => 'gudang2@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang2->id]);
        User::create(['name' => 'Admin Gudang Timur', 'email' => 'gudang3@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang3->id]);

        $itemA = Item::create(['sku' => 'ITM-001', 'name' => 'Item A']);
        $itemB = Item::create(['sku' => 'ITM-002', 'name' => 'Item B']);
        $itemC = Item::create(['sku' => 'ITM-003', 'name' => 'Item C']);

        Stock::create(['item_id' => $itemA->id, 'warehouse_id' => $gudang1->id, 'quantity' => 100]);
        Stock::create(['item_id' => $itemB->id, 'warehouse_id' => $gudang1->id, 'quantity' => 150]);
        Stock::create(['item_id' => $itemA->id, 'warehouse_id' => $gudang2->id, 'quantity' => 50]);
        Stock::create(['item_id' => $itemC->id, 'warehouse_id' => $gudang2->id, 'quantity' => 200]);
        Stock::create(['item_id' => $itemB->id, 'warehouse_id' => $gudang3->id, 'quantity' => 75]);
    }
}
