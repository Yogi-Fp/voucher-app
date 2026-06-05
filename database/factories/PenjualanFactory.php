<?php

namespace Database\Factories;

use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenjualanFactory extends Factory
{
    public function definition(): array
    {
        $voucher = Voucher::inRandomOrder()->first();
        $jumlah  = $this->faker->numberBetween(1, 20);
        $total   = $voucher->harga * $jumlah;

        return [
            'voucher_id'           => $voucher->id,
            'nama_voucher_snapshot'=> $voucher->nama_voucher,
            'harga_saat_dijual'    => $voucher->harga,
            'jumlah'               => $jumlah,
            'total'                => $total,
            'tanggal'              => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'jam'                  => $this->faker->time('H:i:s'),
            'catatan'              => null,
        ];
    }
}