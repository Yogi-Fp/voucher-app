<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Voucher list dari gambar
        $vouchers = [
            ['nama_voucher' => 'AXIS 5 GB / 1 Hari',    'harga' => 8000,   'keterangan' => 'Paket AXIS 5 GB 1 hari'],
            ['nama_voucher' => 'AXIS 15 GB / 1 Hari',   'harga' => 10000,  'keterangan' => 'Paket AXIS 15 GB 1 hari'],
            ['nama_voucher' => 'AXIS 5 GB / 2 Hari',    'harga' => 11000,  'keterangan' => 'Paket AXIS 5 GB 2 hari'],
            ['nama_voucher' => 'AXIS 5 GB / 3 Hari',    'harga' => 13000,  'keterangan' => 'Paket AXIS 5 GB 3 hari'],
            ['nama_voucher' => 'AXIS 5 GB / 5 Hari',    'harga' => 17000,  'keterangan' => 'Paket AXIS 5 GB 5 hari'],
            ['nama_voucher' => 'AXIS 8,5 GB / 3 Hari',  'harga' => 15000,  'keterangan' => 'Paket AXIS 8,5 GB 3 hari'],
            ['nama_voucher' => 'AXIS 12,5 GB / 3 Hari', 'harga' => 18000,  'keterangan' => 'Paket AXIS 12,5 GB 3 hari'],
            ['nama_voucher' => 'AXIS 16 GB / 5 Hari',   'harga' => 25000,  'keterangan' => 'Paket AXIS 16 GB 5 hari'],

            ['nama_voucher' => 'Telkomsel 10 GB / 1 Hari', 'harga' => 12000, 'keterangan' => 'Paket Telkomsel 10 GB 1 hari'],
            ['nama_voucher' => 'Telkomsel 4 GB / 1 Hari',  'harga' => 10000, 'keterangan' => 'Paket Telkomsel 4 GB 1 hari'],
            ['nama_voucher' => 'Telkomsel 7,5 GB / 5 Hari', 'harga' => 18000, 'keterangan' => 'Paket Telkomsel 7,5 GB 5 hari'],
            ['nama_voucher' => 'Telkomsel 3 GB / 7 Hari',  'harga' => 12000, 'keterangan' => 'Paket Telkomsel 3 GB 7 hari'],
            ['nama_voucher' => 'Telkomsel 5 GB / 5 Hari',  'harga' => 15000, 'keterangan' => 'Paket Telkomsel 5 GB 5 hari'],

            ['nama_voucher' => 'Indosat 2 GB / 1 Hari', 'harga' => 7000,  'keterangan' => 'Paket Indosat 2 GB 1 hari'],
            ['nama_voucher' => 'Indosat 5 GB / 3 Hari', 'harga' => 15000, 'keterangan' => 'Paket Indosat 5 GB 3 hari'],

            ['nama_voucher' => 'XL 2 GB / 1 Hari',    'harga' => 6000,  'keterangan' => 'Paket XL 2 GB 1 hari'],
            ['nama_voucher' => 'XL 3 GB / 3 Hari',    'harga' => 13000, 'keterangan' => 'Paket XL 3 GB 3 hari'],
            ['nama_voucher' => 'XL 4,5 GB / 3 Hari',  'harga' => 14000, 'keterangan' => 'Paket XL 4,5 GB 3 hari'],
            ['nama_voucher' => 'XL 7 GB / 3 Hari',    'harga' => 16000, 'keterangan' => 'Paket XL 7 GB 3 hari'],
            ['nama_voucher' => 'XL 4 GB / 5 Hari',    'harga' => 15000, 'keterangan' => 'Paket XL 4 GB 5 hari'],
            ['nama_voucher' => 'XL 5 GB / 5 Hari',    'harga' => 19000, 'keterangan' => 'Paket XL 5 GB 5 hari'],
            ['nama_voucher' => 'XL 9 GB / 5 Hari',    'harga' => 22000, 'keterangan' => 'Paket XL 9 GB 5 hari'],

            ['nama_voucher' => 'Kartu BYU 3 GB',       'harga' => 35000, 'keterangan' => 'Kartu perdana BYU 3 GB'],
            ['nama_voucher' => 'Kartu Telkomsel 3 GB', 'harga' => 35000, 'keterangan' => 'Kartu perdana Telkomsel 3 GB'],
            ['nama_voucher' => 'Kartu Exis 3 GB',      'harga' => 35000, 'keterangan' => 'Kartu perdana Exis 3 GB'],
            ['nama_voucher' => 'Kartu Tri 3 GB',       'harga' => 35000, 'keterangan' => 'Kartu perdana Tri 3 GB'],
            ['nama_voucher' => 'Teh Botol',            'harga' => 6000,  'keterangan' => 'Minuman Teh Botol'],
            ['nama_voucher' => 'Saltcheese',           'harga' => 1000,  'keterangan' => 'Snack Saltcheese'],
            ['nama_voucher' => 'Chocolatos',           'harga' => 500,   'keterangan' => 'Snack Chocolatos'],
            ['nama_voucher' => 'Aqua 4000',            'harga' => 4000,  'keterangan' => 'Air mineral Aqua 4000ml'],
            ['nama_voucher' => 'Sprite',               'harga' => 4000,  'keterangan' => 'Minuman Sprite'],
            ['nama_voucher' => 'Aqua 1000',            'harga' => 1000,  'keterangan' => 'Air mineral Aqua 1000ml'],
            ['nama_voucher' => 'Aqua Menengah',        'harga' => 4000,  'keterangan' => 'Air mineral Aqua ukuran menengah'],
        ];

        foreach ($vouchers as $v) {
            Voucher::create(array_merge($v, ['is_active' => true]));
        }

        // Contoh transaksi 30 hari terakhir
        $allVouchers = Voucher::all();
        $startDate   = now()->subDays(30);

        for ($d = 0; $d <= 30; $d++) {
            $tanggal      = $startDate->copy()->addDays($d)->format('Y-m-d');
            $numTransaksi = rand(3, 15);

            for ($t = 0; $t < $numTransaksi; $t++) {
                $voucher = $allVouchers->random();
                $jumlah  = rand(1, 20);

                Penjualan::create([
                    'voucher_id'            => $voucher->id,
                    'nama_voucher_snapshot' => $voucher->nama_voucher,
                    'harga_saat_dijual'     => $voucher->harga,
                    'jumlah'                => $jumlah,
                    'total'                 => $voucher->harga * $jumlah,
                    'tanggal'               => $tanggal,
                    'jam'                   => sprintf('%02d:%02d:00', rand(7, 21), rand(0, 59)),
                    'catatan'               => null,
                ]);
            }
        }
    }
}