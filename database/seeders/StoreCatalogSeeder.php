<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['ten_danh_muc' => 'Giày thể thao', 'mo_ta' => 'Giày chạy bộ, bóng đá, cầu lông'],
            ['ten_danh_muc' => 'Quần áo thể thao', 'mo_ta' => 'Áo, quần, áo khoác tập luyện và thi đấu'],
            ['ten_danh_muc' => 'Dụng cụ thể thao', 'mo_ta' => 'Vợt, bóng, tạ, thảm tập'],
            ['ten_danh_muc' => 'Phụ kiện thể thao', 'mo_ta' => 'Tất, mũ, băng đô và phụ kiện khác'],
            ['ten_danh_muc' => 'Túi và balo', 'mo_ta' => 'Balo, túi trống đựng đồ thể thao'],
        ] as $category) {
            Category::query()->create($category);
        }

        foreach (['Nike', 'Adidas', 'Yonex', 'Puma', 'Under Armour', 'Li-Ning'] as $brandName) {
            Brand::query()->create(['ten_thuong_hieu' => $brandName]);
        }

        $categories = Category::query()->get()->keyBy('ten_danh_muc');
        $brands = Brand::query()->get()->keyBy('ten_thuong_hieu');

        foreach ($this->products() as $productData) {
            $product = Product::query()->create([
                'danh_muc_id' => $categories[$productData['category']]->id,
                'thuong_hieu_id' => $brands[$productData['brand']]->id,
                'ten_san_pham' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'mo_ta' => $productData['description'],
                'hinh_anh' => $productData['image'],
                'trang_thai' => 'dang_ban',
            ]);

            $product->variants()->createMany($productData['variants']);
        }
    }

    /**
     * @return array<int, array{category: string, brand: string, name: string, description: string, image: string, variants: array<int, array{sku: string, kich_thuoc: string, mau_sac: string, gia: int, so_luong: int}>}>
     */
    private function products(): array
    {
        return [
            [
                'category' => 'Giày thể thao', 'brand' => 'Nike', 'name' => 'Giày chạy bộ Nike Air Zoom',
                'description' => 'Đệm Air Zoom êm ái, nhẹ, phù hợp chạy đường dài hằng ngày.', 'image' => 'giay-nike-air-zoom.jpg',
                'variants' => [
                    ['sku' => 'NIKE-AZ-40-DEN', 'kich_thuoc' => '40', 'mau_sac' => 'Đen', 'gia' => 1850000, 'so_luong' => 10],
                    ['sku' => 'NIKE-AZ-41-DEN', 'kich_thuoc' => '41', 'mau_sac' => 'Đen', 'gia' => 1850000, 'so_luong' => 8],
                    ['sku' => 'NIKE-AZ-42-TRANG', 'kich_thuoc' => '42', 'mau_sac' => 'Trắng', 'gia' => 1900000, 'so_luong' => 5],
                ],
            ],
            [
                'category' => 'Giày thể thao', 'brand' => 'Adidas', 'name' => 'Giày đá bóng Adidas Predator',
                'description' => 'Giày đá bóng sân cỏ nhân tạo, bám sân tốt, kiểm soát bóng chính xác.', 'image' => 'giay-adidas-predator.jpg',
                'variants' => [
                    ['sku' => 'ADI-PRE-40-XANH', 'kich_thuoc' => '40', 'mau_sac' => 'Xanh', 'gia' => 2200000, 'so_luong' => 6],
                    ['sku' => 'ADI-PRE-42-XANH', 'kich_thuoc' => '42', 'mau_sac' => 'Xanh', 'gia' => 2200000, 'so_luong' => 6],
                    ['sku' => 'ADI-PRE-41-DO', 'kich_thuoc' => '41', 'mau_sac' => 'Đỏ', 'gia' => 2300000, 'so_luong' => 4],
                ],
            ],
            [
                'category' => 'Giày thể thao', 'brand' => 'Yonex', 'name' => 'Giày cầu lông Yonex Power Cushion',
                'description' => 'Đế giảm chấn tốt, chống trượt, bảo vệ cổ chân khi di chuyển nhanh.', 'image' => 'giay-yonex-pc.jpg',
                'variants' => [
                    ['sku' => 'YNX-PC-39-TRANG', 'kich_thuoc' => '39', 'mau_sac' => 'Trắng', 'gia' => 2450000, 'so_luong' => 5],
                    ['sku' => 'YNX-PC-41-TRANG', 'kich_thuoc' => '41', 'mau_sac' => 'Trắng', 'gia' => 2450000, 'so_luong' => 7],
                ],
            ],
            [
                'category' => 'Giày thể thao', 'brand' => 'Puma', 'name' => 'Giày chạy bộ Puma Velocity',
                'description' => 'Thiết kế gọn nhẹ, thoáng khí, giá hợp lý cho người mới chạy.', 'image' => 'giay-puma-velocity.jpg',
                'variants' => [
                    ['sku' => 'PUM-VEL-40-XAM', 'kich_thuoc' => '40', 'mau_sac' => 'Xám', 'gia' => 1650000, 'so_luong' => 9],
                    ['sku' => 'PUM-VEL-42-XAM', 'kich_thuoc' => '42', 'mau_sac' => 'Xám', 'gia' => 1650000, 'so_luong' => 9],
                ],
            ],
            [
                'category' => 'Quần áo thể thao', 'brand' => 'Nike', 'name' => 'Áo thun tập luyện Nike Dri-FIT',
                'description' => 'Chất liệu thấm hút mồ hôi, khô nhanh, co giãn thoải mái.', 'image' => 'ao-nike-drifit.jpg',
                'variants' => [
                    ['sku' => 'NIKE-DF-M-DEN', 'kich_thuoc' => 'M', 'mau_sac' => 'Đen', 'gia' => 450000, 'so_luong' => 20],
                    ['sku' => 'NIKE-DF-L-DEN', 'kich_thuoc' => 'L', 'mau_sac' => 'Đen', 'gia' => 450000, 'so_luong' => 20],
                    ['sku' => 'NIKE-DF-XL-TRANG', 'kich_thuoc' => 'XL', 'mau_sac' => 'Trắng', 'gia' => 450000, 'so_luong' => 15],
                ],
            ],
            [
                'category' => 'Quần áo thể thao', 'brand' => 'Adidas', 'name' => 'Quần short Adidas Tiro',
                'description' => 'Quần short thể thao nhẹ, có túi khóa kéo, vải thoáng mát.', 'image' => 'quan-adidas-tiro.jpg',
                'variants' => [
                    ['sku' => 'ADI-TIRO-M-DEN', 'kich_thuoc' => 'M', 'mau_sac' => 'Đen', 'gia' => 380000, 'so_luong' => 25],
                    ['sku' => 'ADI-TIRO-L-DEN', 'kich_thuoc' => 'L', 'mau_sac' => 'Đen', 'gia' => 380000, 'so_luong' => 25],
                ],
            ],
            [
                'category' => 'Quần áo thể thao', 'brand' => 'Under Armour', 'name' => 'Áo khoác gió Under Armour',
                'description' => 'Áo khoác chống gió, chống nước nhẹ, gấp gọn dễ mang theo.', 'image' => 'ao-khoac-ua.jpg',
                'variants' => [
                    ['sku' => 'UA-KG-M-XAM', 'kich_thuoc' => 'M', 'mau_sac' => 'Xám', 'gia' => 890000, 'so_luong' => 10],
                    ['sku' => 'UA-KG-L-XAM', 'kich_thuoc' => 'L', 'mau_sac' => 'Xám', 'gia' => 890000, 'so_luong' => 10],
                ],
            ],
            [
                'category' => 'Quần áo thể thao', 'brand' => 'Puma', 'name' => 'Bộ quần áo bóng đá Puma',
                'description' => 'Bộ đồ thi đấu bóng đá, vải mè thoáng khí, in số theo yêu cầu.', 'image' => 'bo-bong-da-puma.jpg',
                'variants' => [
                    ['sku' => 'PUM-BD-M-DO', 'kich_thuoc' => 'M', 'mau_sac' => 'Đỏ', 'gia' => 520000, 'so_luong' => 12],
                    ['sku' => 'PUM-BD-L-DO', 'kich_thuoc' => 'L', 'mau_sac' => 'Đỏ', 'gia' => 520000, 'so_luong' => 12],
                ],
            ],
            [
                'category' => 'Dụng cụ thể thao', 'brand' => 'Yonex', 'name' => 'Vợt cầu lông Yonex Astrox 88',
                'description' => 'Vợt thiên công, đầu nặng, phù hợp người chơi trình trung bình khá.', 'image' => 'vot-yonex-astrox88.jpg',
                'variants' => [
                    ['sku' => 'YNX-AX88-DEN', 'kich_thuoc' => '', 'mau_sac' => 'Đen', 'gia' => 3200000, 'so_luong' => 6],
                    ['sku' => 'YNX-AX88-DO', 'kich_thuoc' => '', 'mau_sac' => 'Đỏ', 'gia' => 3200000, 'so_luong' => 4],
                ],
            ],
            [
                'category' => 'Dụng cụ thể thao', 'brand' => 'Adidas', 'name' => 'Bóng đá Adidas Al Rihla size 5',
                'description' => 'Bóng thi đấu tiêu chuẩn size 5, độ nảy ổn định.', 'image' => 'bong-adidas-alrihla.jpg',
                'variants' => [['sku' => 'ADI-BONG-S5', 'kich_thuoc' => '5', 'mau_sac' => '', 'gia' => 650000, 'so_luong' => 30]],
            ],
            [
                'category' => 'Dụng cụ thể thao', 'brand' => 'Li-Ning', 'name' => 'Tạ tay Li-Ning bọc cao su',
                'description' => 'Tạ tay bọc cao su chống trơn, bảo vệ sàn, nhiều mức cân.', 'image' => 'ta-tay-lining.jpg',
                'variants' => [
                    ['sku' => 'LN-TA-3KG', 'kich_thuoc' => '3kg', 'mau_sac' => '', 'gia' => 150000, 'so_luong' => 40],
                    ['sku' => 'LN-TA-5KG', 'kich_thuoc' => '5kg', 'mau_sac' => '', 'gia' => 250000, 'so_luong' => 40],
                ],
            ],
            [
                'category' => 'Dụng cụ thể thao', 'brand' => 'Li-Ning', 'name' => 'Thảm tập yoga Li-Ning',
                'description' => 'Thảm dày 6mm, chống trượt hai mặt, kèm dây buộc.', 'image' => 'tham-yoga-lining.jpg',
                'variants' => [
                    ['sku' => 'LN-YOGA-TIM', 'kich_thuoc' => '', 'mau_sac' => 'Tím', 'gia' => 280000, 'so_luong' => 18],
                    ['sku' => 'LN-YOGA-XANH', 'kich_thuoc' => '', 'mau_sac' => 'Xanh', 'gia' => 280000, 'so_luong' => 18],
                ],
            ],
            [
                'category' => 'Phụ kiện thể thao', 'brand' => 'Nike', 'name' => 'Tất thể thao Nike (3 đôi)',
                'description' => 'Tất cổ cao, dày vừa, thấm hút tốt, bộ 3 đôi.', 'image' => 'tat-nike.jpg',
                'variants' => [
                    ['sku' => 'NIKE-TAT-M', 'kich_thuoc' => 'M', 'mau_sac' => 'Trắng', 'gia' => 120000, 'so_luong' => 50],
                    ['sku' => 'NIKE-TAT-L', 'kich_thuoc' => 'L', 'mau_sac' => 'Trắng', 'gia' => 120000, 'so_luong' => 50],
                ],
            ],
            [
                'category' => 'Phụ kiện thể thao', 'brand' => 'Adidas', 'name' => 'Mũ lưỡi trai Adidas',
                'description' => 'Mũ lưỡi trai có thể điều chỉnh size, chống nắng khi chạy ngoài trời.', 'image' => 'mu-adidas.jpg',
                'variants' => [
                    ['sku' => 'ADI-MU-DEN', 'kich_thuoc' => '', 'mau_sac' => 'Đen', 'gia' => 250000, 'so_luong' => 22],
                    ['sku' => 'ADI-MU-TRANG', 'kich_thuoc' => '', 'mau_sac' => 'Trắng', 'gia' => 250000, 'so_luong' => 22],
                ],
            ],
            [
                'category' => 'Túi và balo', 'brand' => 'Nike', 'name' => 'Balo thể thao Nike Brasilia',
                'description' => 'Balo 24L, nhiều ngăn, có ngăn đựng giày riêng.', 'image' => 'balo-nike-brasilia.jpg',
                'variants' => [['sku' => 'NIKE-BALO-DEN', 'kich_thuoc' => '', 'mau_sac' => 'Đen', 'gia' => 690000, 'so_luong' => 14]],
            ],
            [
                'category' => 'Túi và balo', 'brand' => 'Under Armour', 'name' => 'Túi trống Under Armour',
                'description' => 'Túi trống đựng đồ tập, chất liệu chống nước, quai đeo chéo tháo rời.', 'image' => 'tui-trong-ua.jpg',
                'variants' => [
                    ['sku' => 'UA-TUI-DEN', 'kich_thuoc' => '', 'mau_sac' => 'Đen', 'gia' => 790000, 'so_luong' => 11],
                    ['sku' => 'UA-TUI-XANH', 'kich_thuoc' => '', 'mau_sac' => 'Xanh', 'gia' => 790000, 'so_luong' => 9],
                ],
            ],
        ];
    }
}
