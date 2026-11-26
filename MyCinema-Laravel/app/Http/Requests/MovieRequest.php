<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'genre' => ['nullable', 'string', 'max:100'],
            'duration' => ['required', 'integer', 'min:1', 'max:600'],
            'release_date' => ['nullable', 'date'],
            'poster' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
        ];
    }
}
