<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:media,title'],
            'type' => ['required', 'string', 'in:Anime,Manga'],
            'genre' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'numeric', 'min:0', 'max:10'],
            'status' => ['nullable', 'string', 'in:Ongoing,Completed,Upcoming'],
            'episodes_or_chapters' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar.',
            'type.in' => 'Tipe media harus berupa Anime atau Manga.',
            'rating.numeric' => 'Rating harus berupa angka antara 0.0 dan 10.0.',
        ];
    }
}
