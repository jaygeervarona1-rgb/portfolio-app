<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return $this->user()->can('manage-projects');
}

public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'category' => ['required', 'string', 'max:255'],
        'project_url' => ['nullable', 'url', 'max:255'],
        'image' => ['nullable', 'string', 'max:255'],
        'tech' => ['nullable', 'string', 'max:255'],
    ];
}
}
