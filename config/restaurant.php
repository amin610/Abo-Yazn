<?php

return [
    'name' => 'مطعم أبو يزن',
    'slogan' => 'خلي السعادة.. عادة...',
    'phones' => [
        '01044503803',
        '01211121991',
    ],
    'delivery_fee' => (float) env('RESTAURANT_DELIVERY_FEE', 20.00),
    'order_types' => [
        'delivery' => 'توصيل',
        'takeaway' => 'استلام من المطعم',
        'dine_in' => 'تناول الطعام داخل المطعم',
    ],
    'statuses' => [
        'pending' => 'قيد الانتظار',
        'confirmed' => 'تم تأكيد الطلب',
        'preparing' => 'جاري التحضير',
        'ready' => 'الطلب جاهز',
        'out_for_delivery' => 'خرج للتوصيل',
        'delivered' => 'تم التوصيل',
        'cancelled' => 'ملغي',
    ],
];