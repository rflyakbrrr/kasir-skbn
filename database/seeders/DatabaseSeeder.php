<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@sate.com',
            'password' => Hash::make('skbn123'),
        ]);

        $sate    = Category::create(['name' => 'Sate']);
        $gulai   = Category::create(['name' => 'Gulai & Sop']);
        $minum   = Category::create(['name' => 'Minuman']);
        $tambahan = Category::create(['name' => 'Tambahan']);

        Product::insert([
            ['category_id'=>$sate->id,    'name'=>'Sate Kambing (10 tusuk)', 'price'=>35000,'stock'=>100,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$sate->id,    'name'=>'Sate Ayam (10 tusuk)',    'price'=>25000,'stock'=>100,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$sate->id,    'name'=>'Sate Campur (10 tusuk)',  'price'=>30000,'stock'=>100,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$gulai->id,   'name'=>'Gulai Kambing',           'price'=>30000,'stock'=>50, 'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$gulai->id,   'name'=>'Sop Kambing',             'price'=>28000,'stock'=>50, 'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$minum->id,   'name'=>'Es Teh Manis',            'price'=>5000, 'stock'=>200,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$minum->id,   'name'=>'Es Jeruk',                'price'=>7000, 'stock'=>200,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$minum->id,   'name'=>'Air Mineral',             'price'=>3000, 'stock'=>200,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$tambahan->id,'name'=>'Nasi Putih',              'price'=>5000, 'stock'=>200,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>$tambahan->id,'name'=>'Lontong',                 'price'=>4000, 'stock'=>100,'is_active'=>1,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}