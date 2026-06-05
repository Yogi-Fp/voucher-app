<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'voucher_id' => ['required_without:items', 'exists:vouchers,id'],
            'jumlah'     => ['required_without:items', 'integer', 'min:1', 'max:9999'],
            'items'      => ['required_without:voucher_id', 'array'],
            'items.*.voucher_id' => ['required_with:items', 'exists:vouchers,id'],
            'items.*.jumlah'     => ['required_with:items', 'integer', 'min:1', 'max:9999'],
            'tanggal'    => ['required', 'date'],
            'jam'        => ['required', 'date_format:H:i'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'voucher_id.required' => 'Pilih voucher terlebih dahulu.',
            'items.required_without' => 'Tambahkan minimal satu item penjualan.',
            'items.array' => 'Format item tidak valid.',
            'items.*.voucher_id.required_with' => 'Pilih voucher untuk setiap item.',
            'items.*.voucher_id.exists' => 'Voucher tidak ditemukan.',
            'items.*.jumlah.required_with' => 'Jumlah item wajib diisi.',
            'items.*.jumlah.min' => 'Jumlah item minimal 1.',
            'items.*.jumlah.max' => 'Jumlah item maksimal 9999.',
            'voucher_id.exists'   => 'Voucher tidak ditemukan.',
            'jumlah.required'     => 'Jumlah wajib diisi.',
            'jumlah.min'          => 'Jumlah minimal 1.',
            'jumlah.max'          => 'Jumlah maksimal 9999.',
            'tanggal.required'    => 'Tanggal wajib diisi.',
            'jam.required'        => 'Jam wajib diisi.',
            'jam.date_format'     => 'Format jam tidak valid (HH:MM).',
        ];
    }
}