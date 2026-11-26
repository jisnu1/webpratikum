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
        $mediaId = $this->route('media') instanceof \App\Models\Media
            ? $this->route('media')->id
            : $this->route('media');

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('media', 'title')->ignore($mediaId)],
            'type' => ['sometimes', 'required', 'string', 'in:Anime,Manga'],
            'genre' => ['sometimes', 'required', 'string', 'max:255'],
            'rating' => ['sometimes', 'required', 'numeric', 'min:0', 'max:10'],
            'status' => ['sometimes', 'nullable', 'string', 'in:Ongoing,Completed,Upcoming'],
            'episodes_or_chapters' => ['sometimes', 'nullable', 'integer', 'min:1'],
        ];
    }
}
