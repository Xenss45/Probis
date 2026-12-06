<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public const SOURCES = ['Instagram', 'Facebook', 'Google', 'TikTok', 'Lainnya'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[\s-]+/', '', (string) $this->input('phone', ''));

        if (str_starts_with($phone, '+62')) {
            $phone = '0'.substr($phone, 3);
        }

        $this->merge([
            'phone' => $phone,
            'email' => mb_strtolower(trim((string) $this->input('email', ''))),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^0[0-9]{8,14}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'prodi' => ['required', Rule::in(['Teknik Informatika'])],
            'source' => ['required', Rule::in(self::SOURCES)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Masukkan nomor HP Indonesia yang valid, misalnya 081234567890.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'prodi.required' => 'Pilih program studi.',
            'prodi.in' => 'Program studi yang dipilih tidak tersedia.',
            'source.required' => 'Pilih sumber informasi.',
            'source.in' => 'Sumber informasi yang dipilih tidak tersedia.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'phone' => 'nomor HP',
            'email' => 'email',
            'prodi' => 'program studi',
            'source' => 'sumber informasi',
        ];
    }
}
