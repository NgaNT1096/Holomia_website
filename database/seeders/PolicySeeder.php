<?php

namespace Database\Seeders;

use App\Models\Policy;
use Illuminate\Database\Seeder;

/**
 * Nội dung mẫu cho mục "Pháp lý" (nội dung HTML nằm trong database/seeders/policies).
 * Chỉ tạo mục còn thiếu, không ghi đè nội dung đã sửa trong admin.
 * Điều khoản sử dụng và Chính sách bảo mật dùng trang có sẵn nên không nằm ở đây.
 */
class PolicySeeder extends Seeder
{
    public function run()
    {
        $pages = [
            'quy-che-hoat-dong' => ['Quy chế hoạt động', 'Operating regulations'],
            'quyen-va-nghia-vu' => ['Quyền và nghĩa vụ các bên', 'Rights and obligations'],
            'chinh-sach-gia' => ['Chính sách giá', 'Pricing policy'],
            'chinh-sach-thanh-toan' => ['Chính sách thanh toán', 'Payment policy'],
            'chinh-sach-giao-nhan-kich-hoat' => ['Giao nhận và kích hoạt dịch vụ', 'Delivery and activation'],
            'chinh-sach-cham-dut-hoan-tien' => ['Đổi trả và hoàn tiền', 'Returns and refunds'],
            'giai-quyet-khieu-nai' => ['Giải quyết khiếu nại', 'Complaint handling'],
        ];

        $order = 0;
        foreach ($pages as $slug => [$titleVn, $titleEn]) {
            $policy = Policy::firstOrNew(['slug' => $slug]);
            $order++;

            if ($policy->exists) {
                continue;
            }

            $policy->fill([
                'title_vn' => $titleVn,
                'title_en' => $titleEn,
                'content_vn' => file_get_contents(__DIR__ . "/policies/{$slug}.vn.html"),
                'content_en' => file_get_contents(__DIR__ . "/policies/{$slug}.en.html"),
                'id_priority' => $order,
                'is_published' => true,
            ])->save();
        }
    }
}