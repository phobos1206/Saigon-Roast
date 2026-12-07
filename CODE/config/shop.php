<?php

return [
    // Prices are stored as whole VND amounts (no decimals).
    'member_discount_percent' => (int) env('SHOP_MEMBER_DISCOUNT_PERCENT', 10),
    'delivery_fee'            => (int) env('SHOP_DELIVERY_FEE', 30000),
];
