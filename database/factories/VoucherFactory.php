<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VoucherFactory extends Factory
{
    public function definition(): array
    {
        $denominations = [5000, 10000, 20000, 50000, 100000];
        $harga = $this->faker->randomElement($denominations);

        return [
            'nama_voucher' => 'Voucher ' . number_format($harga / 1000, 0) . 'K',
            'harga'        => $harga,
            'keterangan'   => $this->faker->optional()->sentence(),
            'is_active'    => true,
        ];
    }
}