<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void {
        $pages = [
        ['title'=>'Chính sách thanh toán','slug'=>'chinh-sach-thanh-toan','content'=>'...'],
        ['title'=>'Vận chuyển & kiểm tra hàng','slug'=>'van-chuyen-kiem-tra-hang','content'=>'...'],
        ['title'=>'Chính sách đổi trả','slug'=>'chinh-sach-doi-tra','content'=>'...'],
        ['title'=>'Chính sách bảo mật','slug'=>'chinh-sach-bao-mat','content'=>'...'],
        ['title'=>'Điều khoản dịch vụ','slug'=>'dieu-khoan-dich-vu','content'=>'...'],
        ];
        foreach($pages as $p) \App\Models\Page::firstOrCreate(['slug'=>$p['slug']], $p);
    }
}
