<?php

namespace App\Http\Requests\Barang;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBarangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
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
}
