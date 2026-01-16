<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        
        // Admin bisa mengubah status ke rejected
        if ($user->role === 'admin' && $this->status === 'rejected') {
            return true;
        }
        
        // Technician hanya bisa mengubah status tugas mereka sendiri
        if ($user->role === 'technician') {
            $complaint = $this->route('complaint');
            return $complaint && $complaint->technician_id === $user->id;
        }
        
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'status' => ['required', Rule::in(['in_progress', 'completed', 'rejected'])],
        ];
        
        // Jika status completed, wajib upload photo_after
        if ($this->status === 'completed') {
            $rules['photo_after'] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'];
        }
        
        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'photo_after.required' => 'Foto bukti perbaikan wajib diunggah saat menyelesaikan tugas.',
            'photo_after.image' => 'File harus berupa gambar.',
            'photo_after.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'photo_after.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}