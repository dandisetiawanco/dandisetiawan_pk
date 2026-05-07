<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class KaryawanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nama' => 'required|string|max:255',
            'Tgl_Lahir' => 'required|date',
            'Gaji' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'Nama.required' => 'Nama wajib diisi',
            'Tgl_Lahir.required' => 'Tanggal lahir wajib diisi',
            'Tgl_Lahir.date' => 'Format tanggal lahir tidak valid',
            'Gaji.required' => 'Gaji wajib diisi',
            'Gaji.numeric' => 'Gaji harus berupa angka',
            'Gaji.min' => 'Gaji tidak boleh kurang dari 0',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Validasi gagal',
            'data' => $validator->errors(),
        ], 422));
    }
}
