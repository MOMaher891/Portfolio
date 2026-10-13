<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $projectId = $this->route('project')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('projects', 'slug')->ignore($projectId)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'concept' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'area_sqm' => ['nullable', 'numeric', 'min:1'],
            'architectural_style' => ['nullable', 'string', 'max:100'],
            'service_type' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:' . (date('Y') + 2)],
            'client_name' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'image', 'max:15360'], // up to 15MB 4K render
            'new_images.*' => ['nullable', 'image', 'max:25600'],
            'new_image_types.*' => ['nullable', 'in:gallery,before,after,floor_plan'],
            'new_image_captions.*' => ['nullable', 'string', 'max:255'],
        ];
    }
}
