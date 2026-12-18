<?php

/**
 * Blog authors & GSM technical team (E-E-A-T Entity Signal).
 * Single source of truth for:
 * - /tac-gia/{slug} profile pages
 * - .blog-author-bio block on blog articles
 * - BlogPosting author Person JSON-LD (with sameAs Facebook entity verification)
 * - /gioi-thieu team directory
 */
return [
    'default' => 'Trần Kế Khang',

    'people' => [
        'Trần Kế Khang' => [
            'name' => 'Trần Kế Khang',
            'slug' => 'tran-ke-khang',
            'job_title' => 'Founder & Kỹ thuật viên GSM',
            'experience' => '5+ năm kinh nghiệm phần cứng & giải pháp GSM',
            'facebook' => 'https://www.facebook.com/trankekhang07082000/',
            'zalo' => '0777333763',
            'avatar' => '/images/authors/tran-ke-khang.webp',
            'short_bio' => 'Founder & Kỹ thuật viên GSM với hơn 5 năm kinh nghiệm thực chiến sửa chữa điện thoại – laptop; sáng lập và vận hành hệ thống UnlockTool.us & ThueTaiKhoan.com.vn.',
            'bio' => 'Kỹ thuật viên sửa chữa phần cứng và phần mềm điện thoại – laptop với hơn 5 năm kinh nghiệm thực chiến tại cửa hàng. Anh là người sáng lập hệ thống UnlockTool.us và ThueTaiKhoan.com.vn, trực tiếp kiểm thử các phiên bản UnlockTool, giải pháp xóa FRP, bypass iCloud, mở khóa Xiaomi/Samsung và xây dựng nền tảng cho thuê tài khoản GSM tự động 24/7 cho cộng đồng thợ Việt Nam.',
            'specialties' => [
                'UnlockTool & giải pháp mở khóa FRP / KG Lock',
                'Sửa chữa phần cứng điện thoại & Laptop chuyên sâu',
                'Kiến trúc hệ thống cấp tài khoản GSM tự động 24/7',
                'Tối ưu quy trình nạp ROM, EDL 9008 & BROM MediaTek',
            ],
        ],
        'Thanh Tài' => [
            'name' => 'Thanh Tài',
            'slug' => 'thanh-tai',
            'job_title' => 'Đồng sáng lập & Kỹ thuật viên GSM',
            'experience' => '6+ năm kinh nghiệm phần mềm GSM & IT',
            'facebook' => 'https://www.facebook.com/kimtulongz',
            'zalo' => '0799161640',
            'avatar' => '/images/authors/thanh-tai.webp',
            'short_bio' => 'Đồng sáng lập UnlockTool.us & ThueTaiKhoan.com.vn; 6 năm kinh nghiệm chuyên sâu phần mềm GSM, up ROM, xóa FRP, mở khóa iCloud, Samsung, Xiaomi, OPPO từ xa.',
            'bio' => 'Đồng sáng lập UnlockTool.us và ThueTaiKhoan.com.vn, phụ trách kỹ thuật phần mềm GSM và hỗ trợ xử lý các ca mở khóa từ xa qua UltraViewer/TeamViewer. Với nền tảng IT và 6 năm kinh nghiệm thực chiến trên các dòng Samsung, Xiaomi, OPPO, Vivo và iPhone, anh trực tiếp biên soạn nhiều tài liệu hướng dẫn cài đặt Driver và khắc phục lỗi UnlockTool cho kỹ thuật viên.',
            'specialties' => [
                'Xóa FRP, Mi Account, iCloud & mở khóa từ xa',
                'Flash Firmware Odin, Fastboot, EDL & BROM',
                'Khắc phục lỗi Driver USB / chữ ký số Windows 10/11',
                'Vận hành kỹ thuật các công cụ UnlockTool, Griffin, DFT Pro',
            ],
        ],
        'Mai Quyên' => [
            'name' => 'Mai Quyên',
            'slug' => 'mai-quyen',
            'job_title' => 'Chuyên viên hỗ trợ cấp tài khoản GSM 24/7',
            'experience' => '4+ năm hỗ trợ khách hàng & vận hành GSM',
            'facebook' => 'https://www.facebook.com/Maiquyen1620',
            'zalo' => '0777333763',
            'avatar' => '/images/authors/mai-quyen.webp',
            'short_bio' => 'Phụ trách trực hỗ trợ khách hàng 24/7 tại UnlockTool.us: xử lý đối soát thanh toán, đổi tài khoản kẹt PC và hướng dẫn đăng nhập cho kỹ thuật viên mới.',
            'bio' => 'Gắn bó hơn 4 năm trong lĩnh vực dịch vụ GSM, chị phụ trách trực chính kênh hỗ trợ Zalo 24/7 của UnlockTool.us: hỗ trợ đổi tài khoản nhanh khi khách gặp lỗi Binded PC, kiểm tra giao dịch chuyển khoản và hướng dẫn thao tác cho khách mới thuê lần đầu.',
            'specialties' => [
                'Hỗ trợ cấp & đổi tài khoản UnlockTool 24/7',
                'Đối soát giao dịch tự động & bảo hành phiên thuê',
                'Hướng dẫn đăng nhập & xử lý lỗi tài khoản cơ bản',
            ],
        ],
    ],
];
