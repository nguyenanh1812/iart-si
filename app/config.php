<?php
return [
    'site_name'   => 'IART-SI',
    'tagline'     => 'Viện Công nghệ xanh Argon',
    'description' => 'Viện Công nghệ xanh Argon (IART-SI): nơi khoa học đỉnh cao hòa cùng nhịp thở của tự nhiên. Nghiên cứu công nghệ Quang Sinh và vi chất thực vật.',
    'og_image'    => '',
    'timezone'    => 'Asia/Ho_Chi_Minh',

    // Nếu web nằm trong thư mục con của tên miền (vd: tenmien.com/web) thì ghi '/web',
    // đồng thời sửa RewriteBase trong .htaccess. Đặt ở gốc tên miền thì để ''.
    'base'        => '',

    // Email nhận thông báo khi có người gửi form liên hệ (để trống nếu không cần).
    'notify_email' => '',

    // Mục form liên hệ trên trang chủ
    'contact_anchor' => 'hop-tac',

    'categories'  => ['Tin Viện', 'Thông báo', 'Nghiên cứu', 'Hội thảo', 'Hợp tác', 'Đào tạo'],

    // Giao diện: 'classic' (bố cục hiện tại) hoặc 'portal' (kiểu cổng thông tin:
    // tin tức + thông báo + lối tắt). Bài thuộc mục "Thông báo" hiện ở cột Thông báo.
    'theme'       => getenv('SITE_THEME') ?: 'classic',
];
