<?php
namespace Database\Seeders\Akun;
use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class Akun extends Seeder
{
    public function run(): void
    {
        $gudang1 = Warehouse::create(['name' => 'Gudang Pusat', 'location' => 'Jakarta']);
        $gudang2 = Warehouse::create(['name' => 'Gudang Cabang Barat', 'location' => 'Tangerang']);
        $gudang3 = Warehouse::create(['name' => 'Gudang Cabang Timur', 'location' => 'Bekasi']);
        User::create(['name' => 'Admin Gudang Pusat', 'email' => 'gudang1@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang1->id]);
        User::create(['name' => 'Admin Gudang Barat', 'email' => 'gudang2@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang2->id]);
        User::create(['name' => 'Admin Gudang Timur', 'email' => 'gudang3@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang3->id]);
    }
}
