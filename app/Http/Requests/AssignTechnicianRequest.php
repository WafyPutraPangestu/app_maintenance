<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignTechnicianRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Hanya admin yang bisa assign technician
        return $this->user() && $this->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'technician_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    // Validasi bahwa user yang dipilih adalah technician
                    $user = \App\Models\User::find($value);
                    if (!$user || $user->role !== 'technician') {
                        $fail('User yang dipilih bukan teknisi.');
                    }
                    
                    // Validasi bahwa technician tersedia
                    if ($user && $user->technician && !$user->technician->is_available) {
                        $fail('Teknisi yang dipilih sedang tidak tersedia.');
                    }
                },
            ],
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
            'technician_id.required' => 'Teknisi wajib dipilih.',
            'technician_id.exists' => 'Teknisi yang dipilih tidak ditemukan.',
        ];
    }
}