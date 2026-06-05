<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_voucher' => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'keterangan'   => ['nullable', 'string', 'max:500'],
            'is_active'    => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_voucher.required' => 'Nama voucher wajib diisi.',
            'nama_voucher.max'      => 'Nama voucher maksimal 100 karakter.',
            'harga.required'        => 'Harga voucher wajib diisi.',
            'harga.numeric'         => 'Harga harus berupa angka.',
            'harga.min'             => 'Harga tidak boleh negatif.',
        ];
    }
}