<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ambil ID media dari URL
        $mediaId = $this->route('media') ? $this->route('media')->id : null;

        return [
            // 'sometimes' artinya boleh tidak dikirim saat update
            'title' => [
                'sometimes', 'string', 'max:255',
                Rule::unique('media', 'title')->ignore($mediaId) // Abaikan ID ini saat cek duplikat
            ],
            'type' => 'sometimes|string|max:255',
            'genre' => 'sometimes|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }
}