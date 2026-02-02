<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdukRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return session("username") != null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "nama" => ['required'],
            "harga" => ['required'],
            "satuan" => ['required'],
            "stok" => ['numeric'],
            "kategori" => ['required', "not_in:Pilih"],
            "deskripsi" => ['required'],
            "foto" => ['required', "file", "mimes:jpg,png,jpeg"],
        ];
    }

    public function messages(): array
    {
        return [
            "nama.required" => "Nama tidak boleh kosong!",
            "harga.required" => "Harga tidak boleh kosong!",
            "satuan.required" => "Satuan tidak boleh kosong!",
            "deskripsi.required" => "Deskripsi tidak boleh kosong",
            "foto.required" => "Foto tidak boleh kosong!",

        ];
    }
}
