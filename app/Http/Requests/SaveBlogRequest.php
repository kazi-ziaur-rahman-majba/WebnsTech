<?php

namespace App\Http\Requests;

use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class SaveBlogRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $custom = $this->filled('slug');
        $source = $custom ? $this->input('slug') : $this->input('title');
        if (is_string($source)) {
            $slug = $custom ? Slug::fromInput($source) : Str::slug($source);
            $this->merge(['slug' => $slug ?: Str::slug($source, '-', null)]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'slug' => ['required', 'string', 'max:255'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'alt' => ['required', 'string', 'max:255'],
            'language' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'meta_title' => ['required', 'string'],
            'meta_description' => ['required', 'string'],
            'short_description' => ['required', 'string'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:Draft,Publish'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'distinct', 'exists:tags,id'],
        ];
    }
}
