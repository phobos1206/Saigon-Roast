<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SaigonRoastSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tài khoản Admin & Member mẫu
        User::updateOrCreate(
            ['email' => 'admin@saigonroast.vn'],
            [
                'name'      => 'Saigon Roast Admin',
                'password'  => Hash::make('Admin@123'),
                'phone'     => '0901234567',
                'address'   => '120 Nguyễn Huệ, Quận 1',
                'city'      => 'Ho Chi Minh City',
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'lan.member@saigonroast.vn'],
            [
                'name'      => 'Nguyễn Ngọc Lan',
                'password'  => Hash::make('Member@123'),
                'phone'     => '0912345678',
                'address'   => '268 Lý Thường Kiệt, Quận 10',
                'city'      => 'Ho Chi Minh City',
                'role'      => 'customer',
                'is_active' => true,
            ]
        );

        // 2. Danh mục sản phẩm cà phê Việt Nam
        $catBeans = Category::updateOrCreate(
            ['slug' => 'whole-bean-coffee'],
            ['name' => 'Cà phê Hạt Nguyên Chất', 'description' => 'Cà phê hạt rang mộc từ vùng cao nguyên Việt Nam', 'is_active' => true]
        );

        $catGround = Category::updateOrCreate(
            ['slug' => 'ground-coffee'],
            ['name' => 'Cà phê Xay Sẵn (Phin / Máy)', 'description' => 'Xay chuẩn cỡ hạt cho pha Phin truyền thống và Espresso', 'is_active' => true]
        );

        $catPhin = Category::updateOrCreate(
            ['slug' => 'phin-accessories'],
            ['name' => 'Phin & Dụng Cụ Pha Chế', 'description' => 'Phin nhôm truyền thống, bình Pour-over và phụ kiện', 'is_active' => true]
        );

        // 3. Sản phẩm mẫu
        $products = [
            [
                'category_id'   => $catBeans->id,
                'name'          => 'Cầu Đất Arabica Washed 250g',
                'slug'          => 'cau-dat-arabica-washed-250g',
                'roast_level'   => 'Medium',
                'origin'        => 'Cầu Đất, Đà Lạt',
                'tasting_notes' => 'Hương hoa, Cam chanh, Caramel nhẹ',
                'weight_grams'  => 250,
                'price'         => 185000,
                'stock'         => 40,
                'description'   => 'Hạt Arabica Typica & Catimor trồng ở độ cao 1.550m, sơ chế ướt cho vị chua thanh tinh tế.',
                'is_active'     => true,
            ],
            [
                'category_id'   => $catBeans->id,
                'name'          => 'Buôn Ma Thuột Fine Robusta Honey 500g',
                'slug'          => 'bmt-fine-robusta-honey-500g',
                'roast_level'   => 'Dark',
                'origin'        => 'Buôn Ma Thuột, Đắk Lắk',
                'tasting_notes' => 'Sô-cô-la đen, Hạt dẻ rang, Đậm vị',
                'weight_grams'  => 500,
                'price'         => 160000,
                'stock'         => 55,
                'description'   => 'Robusta hái chín 100%, sơ chế Honey giữ hậu ngọt sâu, phù hợp cà phê sữa đá Sài Gòn.',
                'is_active'     => true,
            ],
            [
                'category_id'   => $catGround->id,
                'name'          => 'Saigon Signature Phin Blend 500g',
                'slug'          => 'saigon-signature-phin-blend-500g',
                'roast_level'   => 'Medium-Dark',
                'origin'        => 'Lâm Đồng & Đắk Lắk',
                'tasting_notes' => 'Ca cao, Đường nâu, Cân bằng',
                'weight_grams'  => 500,
                'price'         => 145000,
                'stock'         => 60,
                'description'   => 'Phối trộn 70% Fine Robusta và 30% Arabica Cầu Đất, xay sẵn chuẩn pha phin truyền thống.',
                'is_active'     => true,
            ],
            [
                'category_id'   => $catPhin->id,
                'name'          => 'Phin Cà Phê Nhôm Anode Cao Cấp',
                'slug'          => 'phin-ca-phe-nhom-anode',
                'roast_level'   => null,
                'origin'        => 'Việt Nam',
                'tasting_notes' => 'Dung tích 170ml, giữ nhiệt tốt',
                'weight_grams'  => 150,
                'price'         => 65000,
                'stock'         => 30,
                'description'   => 'Phin nhôm dày dặn, lỗ lọc đều giúp chiết xuất cà phê đậm đà không cặn.',
                'is_active'     => true,
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 4. Mã giảm giá mẫu
        Coupon::updateOrCreate(
            ['code' => 'SAIGON10'],
            [
                'type'         => 'percent',
                'value'        => 10,
                'min_subtotal' => 150000,
                'usage_limit'  => 100,
                'is_active'    => true,
            ]
        );
    }
}
