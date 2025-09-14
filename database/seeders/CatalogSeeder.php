<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void {
        $cats = [
            ['name'=>'Bông tai','slug'=>'bong-tai'],
            ['name'=>'Dây chuyền','slug'=>'day-chuyen'],
            ['name'=>'Vòng tay','slug'=>'vong-tay'],
            ['name'=>'Nhẫn','slug'=>'nhan'],
        ];
        foreach ($cats as $c) $catIds[$c['slug']] = \App\Models\Category::firstOrCreate($c)->id;

        $p = \App\Models\Product::create([
            'category_id'=>$catIds['bong-tai'],
            'name'=>'Bông Tai Jumm',
            'slug'=>'bong-tai-jumm',
            'short_desc'=>'Bạc 925 mạ vàng 14K, đá Zirconia.',
            'price'=>220000, 'sale_price'=>210000,
            'is_featured'=>true, 'stock'=>50,
            'attributes'=>['chat_lieu'=>'Bạc 925 mạ vàng 14K','da'=>'Zirconia','kieu_dang'=>'khuyên tròn']
        ]);
        $p->variants()->createMany([
            ['name'=>'Gold','extra_price'=>0,'stock'=>20],
            ['name'=>'Silver','extra_price'=>0,'stock'=>30],
        ]);
    }
}
