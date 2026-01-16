<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Hanya admin yang bisa update user
        return $this->user() && $this->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user'); // Ambil ID dari route parameter

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['sometimes', 'required', Rule::in(['admin', 'tenant', 'technician'])],
            
            // Data tambahan untuk tenant
            'unit_number' => ['sometimes', 'required_if:role,tenant', 'string', 'max:50'],
            'phone' => ['sometimes', 'required_if:role,tenant', 'string', 'max:20'],
            
            // Data tambahan untuk technician
            'specialization' => ['sometimes', 'required_if:role,technician', 'string', 'max:100'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role wajib dipilih.',
            'unit_number.required_if' => 'Nomor unit wajib diisi untuk tenant.',
            'phone.required_if' => 'Nomor telepon wajib diisi untuk tenant.',
            'specialization.required_if' => 'Spesialisasi wajib diisi untuk teknisi.',
        ];
    }
}