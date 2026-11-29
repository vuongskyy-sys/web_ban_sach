<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@bookstore.vn'],
            [
                'name' => 'Quan Tri Vien',
                'password' => Hash::make('Admin@123456'),
                'phone' => '0901234567',
                'address' => 'Quan 1, TP. Ho Chi Minh',
                'role' => 'admin',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'khachhang@gmail.com'],
            [
                'name' => 'Nguyen Van A',
                'password' => Hash::make('User@123456'),
                'phone' => '0987654321',
                'address' => '123 Nguyen Trai, Phuong Ben Thanh, Quan 1, TP.HCM',
                'role' => 'customer',
            ]
        );

        $vanHoc = Category::firstOrCreate(
            ['slug' => 'van-hoc'],
            [
                'name' => 'Van Hoc',
                'description' => 'Cac tac pham tieu thuyet, truyen ngan dac sac trong va ngoai nuoc',
            ]
        );

        $kinhTe = Category::firstOrCreate(
            ['slug' => 'kinh-te'],
            [
                'name' => 'Kinh Te',
                'description' => 'Sach quan tri, khoi nghiep, dau tu va tai chinh kinh doanh',
            ]
        );

        $kyNang = Category::firstOrCreate(
            ['slug' => 'ky-nang-song'],
            [
                'name' => 'Ky Nang Song',
                'description' => 'Phat trien ban than, ky nang giao tiep va tu duy tich cuc',
            ]
        );

        $author1 = Author::firstOrCreate(
            ['name' => 'Paulo Coelho'],
            ['bio' => 'Nha van noi tieng nguoi Brazil voi tac pham Nha gia kim']
        );

        $author2 = Author::firstOrCreate(
            ['name' => 'Dale Carnegie'],
            ['bio' => 'Chuyen gia phat trien ban than va nghe thuat hung bien']
        );

        $author3 = Author::firstOrCreate(
            ['name' => 'Nguyen Nhat Anh'],
            ['bio' => 'Nha van hang dau Viet Nam ve de tai tuoi hoc tro']
        );

        $books = [
            [
                'category_id' => $vanHoc->id,
                'author_id' => $author1->id,
                'title' => 'Nha Gia Kim',
                'slug' => 'nha-gia-kim',
                'description' => 'Cuon sach ban chay thu hai the gioi chi sau Kinh Thanh, ke ve hanh trinh di tim kho bau cua cau be chan cuu Santiago.',
                'price' => 89000,
                'sale_price' => 71000,
                'stock' => 50,
                'image' => 'books/nha-gia-kim.jpg',
            ],
            [
                'category_id' => $kyNang->id,
                'author_id' => $author2->id,
                'title' => 'Dac Nhan Tam',
                'slug' => 'dac-nhan-tam',
                'description' => 'Cuon sach nghe thuat thu phuc long nguoi kinh dien nhat moi thoi dai cua Dale Carnegie.',
                'price' => 98000,
                'sale_price' => 79000,
                'stock' => 100,
                'image' => 'books/dac-nhan-tam.jpg',
            ],
            [
                'category_id' => $vanHoc->id,
                'author_id' => $author3->id,
                'title' => 'Mat Biec',
                'slug' => 'mat-biec',
                'description' => 'Cau chuyen tinh dep nhung buon cua Ngan va Ha Lan giua lang Do tho mong.',
                'price' => 110000,
                'sale_price' => null,
                'stock' => 30,
                'image' => 'books/mat-biec.jpg',
            ],
            [
                'category_id' => $kinhTe->id,
                'author_id' => $author2->id,
                'title' => 'Quang Ganh Lo Di Va Vui Song',
                'slug' => 'quang-ganh-lo-di-va-vui-song',
                'description' => 'Cam nang vuot qua lo au, tim lai su binh an va niem vui trong cong viec va cuoc song.',
                'price' => 95000,
                'sale_price' => 85000,
                'stock' => 20,
                'image' => 'books/quang-ganh-lo-di.jpg',
            ],
            [
                'category_id' => $vanHoc->id,
                'author_id' => $author3->id,
                'title' => 'Cho Toi Xin Mot Ve Di Tuoi Tho',
                'slug' => 'cho-toi-xin-mot-ve-di-tuoi-tho',
                'description' => 'Chuyen tau tro ve nhung thang ngay trong treo, hon nhien cua tuoi tho.',
                'price' => 85000,
                'sale_price' => 75000,
                'stock' => 15,
                'image' => 'books/cho-toi-xin-mot-ve-di-tuoi-tho.jpg',
            ],
        ];

        foreach ($books as $bookData) {
            Book::firstOrCreate(['slug' => $bookData['slug']], $bookData);
        }
    }
}
