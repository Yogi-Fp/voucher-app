<?php
require __DIR__ . '/vendor/autoload.php';
foreach (App\Models\Voucher::where('nama_voucher','like','%Aqua%')
    ->orWhere('nama_voucher','like','%Sprite%')
    ->orWhere('nama_voucher','like','%Saltcheese%')
    ->get() as $v) {
    echo $v->nama_voucher . "\n";
}
