<?php

namespace Database\Seeders;

use App\Application\Services\InventoryService;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(['email'=>'admin@besra.test'],[
            'name'=>'Administrator Besra','password'=>Hash::make('Password123!'),'role'=>'admin','is_active'=>true,
        ]);
        User::query()->updateOrCreate(['email'=>'petugas@besra.test'],[
            'name'=>'Petugas Gudang','password'=>Hash::make('Password123!'),'role'=>'petugas','is_active'=>true,
        ]);
        User::query()->updateOrCreate(['email'=>'pimpinan@besra.test'],[
            'name'=>'Pimpinan','password'=>Hash::make('Password123!'),'role'=>'pimpinan','is_active'=>true,
        ]);

        $atk = Category::query()->firstOrCreate(['name'=>'Alat Tulis Kantor'],['description'=>'Perlengkapan administrasi dan kantor']);
        $operasional = Category::query()->firstOrCreate(['name'=>'Peralatan Operasional'],['description'=>'Peralatan penunjang kegiatan operasional']);
        $kemasan = Category::query()->firstOrCreate(['name'=>'Bahan Kemasan'],['description'=>'Bahan untuk pengemasan barang']);
        $pcs = Unit::query()->firstOrCreate(['symbol'=>'pcs'],['name'=>'Pieces']);
        $box = Unit::query()->firstOrCreate(['symbol'=>'box'],['name'=>'Kotak']);
        $roll = Unit::query()->firstOrCreate(['symbol'=>'roll'],['name'=>'Gulungan']);

        $supplier = Supplier::query()->firstOrCreate(['code'=>'SUP-001'],[
            'name'=>'PT Sumber Niaga Pekanbaru','address'=>'Pekanbaru, Riau','phone'=>'0761-555001',
        ]);
        Supplier::query()->firstOrCreate(['code'=>'SUP-002'],[
            'name'=>'CV Mitra Perkasa','address'=>'Pekanbaru, Riau','phone'=>'0761-555002',
        ]);

        $items = [
            Item::query()->firstOrCreate(['code'=>'BRG-001'],['name'=>'Kertas A4','category_id'=>$atk->id,'unit_id'=>$box->id,'minimum_stock'=>5,'current_stock'=>0,'is_active'=>true]),
            Item::query()->firstOrCreate(['code'=>'BRG-002'],['name'=>'Tinta Printer Hitam','category_id'=>$atk->id,'unit_id'=>$pcs->id,'minimum_stock'=>10,'current_stock'=>0,'is_active'=>true]),
            Item::query()->firstOrCreate(['code'=>'BRG-003'],['name'=>'Lakban Bening','category_id'=>$kemasan->id,'unit_id'=>$roll->id,'minimum_stock'=>15,'current_stock'=>0,'is_active'=>true]),
            Item::query()->firstOrCreate(['code'=>'BRG-004'],['name'=>'Sarung Tangan Kerja','category_id'=>$operasional->id,'unit_id'=>$pcs->id,'minimum_stock'=>20,'current_stock'=>0,'is_active'=>true]),
        ];

        if (\App\Models\IncomingGood::query()->doesntExist()) {
            app(InventoryService::class)->recordIncoming([
                'date'=>date('Y-m-d'),'supplier_id'=>$supplier->id,'note'=>'Saldo awal data demonstrasi',
                'items'=>[
                    ['item_id'=>$items[0]->id,'quantity'=>12],['item_id'=>$items[1]->id,'quantity'=>25],
                    ['item_id'=>$items[2]->id,'quantity'=>30],['item_id'=>$items[3]->id,'quantity'=>40],
                ],
            ],$admin->id);
        }
    }
}
