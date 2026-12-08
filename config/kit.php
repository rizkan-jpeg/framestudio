<?php

return [
    'name' => env('APP_NAME', 'FrameStudio'),
    'tagline' => 'Booking jasa fotografi',
    'logo' => 'F',
    'fonts' => 'https://fonts.bunny.net/css?family=cormorant-garamond:500,600,600i,700|manrope:400,500,600,700&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1542992933-ce75d0187ec1?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Cahaya yang tepat, momen yang tidak terulang.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Booking', 'admin.bookings.index', 'calendar', 'admin.bookings.*'],
        ['Paket', 'admin.packages.index', 'camera', 'admin.packages.*'],
        ['Fotografer', 'admin.photographers.index', 'users', 'admin.photographers.*'],
        ['Pengguna', 'admin.users.index', 'briefcase', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Paket foto', 'packages.index', 'camera', 'packages.*'],
        ['Booking saya', 'bookings.index', 'calendar', 'bookings.*'],
    ],

    'demo_notice' => 'Proyek portofolio — studio, fotografer, dan pembayaran adalah simulasi dengan data contoh.',
];
