<?php
$body = [
    'from' => ['country' => 'US', 'postal_code' => '10001'],
    'to' => ['country' => 'DE', 'postal_code' => '10117'],
    'parcel' => ['weight_g' => 2400, 'length_mm' => 300, 'width_mm' => 200, 'height_mm' => 150],
];
$ch = curl_init('https://shipto.world/api/v1/rates');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . getenv('SHIPTO_KEY'), 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($body),
]);
echo curl_exec($ch), "\n";
