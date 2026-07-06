<?php

namespace App\Http\Requests\Barang;

use Illuminate\Foundation\Http\FormRequest;

class StoreBarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cabang_id'   => 'required|integer|in:1,2,3',
            'kode_cabang' => 'required|max:10',
            'nama_cabang' => 'required|max:100',
            'alamat'      => 'required',
            'kota'        => 'required|max:100',
            'telepon'     => 'nullable|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique'   => 'Kode barang sudah digunakan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'satuan.required'      => 'Satuan wajib diisi.',
        ];
    }
}
