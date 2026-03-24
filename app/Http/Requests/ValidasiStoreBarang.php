<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidasiStoreBarang extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Jika semua user bisa create barang, ubah ke true
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:2',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:10',
        ];
    }

    /**
     * Optional: custom message
     */
    public function messages()
    {
        return [
            'nama.required' => 'Nama barang wajib diisi',
            'nama.max' => 'Nama barang max 2',
            'jumlah.required' => 'Jumlah wajib diisi',
            'jumlah.integer' => 'Jumlah harus angka',
            'satuan.required' => 'Satuan wajib diisi',
        ];
    }
}