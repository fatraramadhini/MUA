<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrasiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "username" => ["required"],
            "email" => ['required', "email", "unique:users,email"],
            "no_hp" => ['required', "numeric"],
            "password" => ['required', 'min:6', "confirmed"],
        ];
    }

    public function messages(): array
    {
        return [
            "username.required" => "Username tidak boleh kosong!",
            "username.max" => "Username maksimal 30 karakter",
            "email.required" => "Email tidak boleh kosong!",
            "email.email" => "Mohon masukan email yang sesuai!",
            "no_hp.required" => "Nomor hp tidak boleh kosong!",
            "no_hp.numeric" => "Nomor hp harus berupa angka!",
            // "alamat.required" => "Alamat tidak boleh kosong!",
            "password.required" => "Password tidak boleh kosong!",
            "password.min" => "Password minimal 10 karakter!",
            "password.confirmed" => "Konfirmasi password tidak sama!"
        ];
    }
}
