<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Tambahkan ini

class UpdateMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // <--- UBAH JADI TRUE
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Gunakan Rule::unique dan kecualikan ID yang sedang diupdate agar tidak error "title sudah ada"
            'title' => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('media', 'title')->ignore($this->route('media'))
            ],
            'type' => ['required', 'string'],
            'genre' => ['required', 'string'],
        ];
    }
}