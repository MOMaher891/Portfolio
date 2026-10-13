<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'architect_name' => ['nullable', 'string', 'max:255'],
            'architect_title' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:500'],
            'bio_short' => ['nullable', 'string', 'max:500'],
            'bio_long' => ['nullable', 'string', 'max:3000'],
            'specialty_tags' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'studio_address' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'behance' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'years_experience' => ['nullable', 'string', 'max:50'],
            'projects_completed' => ['nullable', 'string', 'max:50'],
            'awards_count' => ['nullable', 'string', 'max:50'],
            'avatar_file' => ['nullable', 'image', 'max:10240'],
            'portfolio_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:35840'], // up to 35MB
        ];
    }
}
