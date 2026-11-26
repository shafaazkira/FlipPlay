<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mediaId = $this->route('media') ? $this->route('media')->id : null;

        return [
            'title' => [
                'required', 'string', 'max:255',
                Rule::unique('media', 'title')->ignore($mediaId) // Anti duplikat
            ],
            'type' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media ini sudah ada di sistem.',
        ];
    }
}