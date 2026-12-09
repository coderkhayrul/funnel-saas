<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCmsTestimonialsFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_super_admin;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'testimonials' => ['nullable', 'array', 'max:20'],
            'testimonials.*.name' => ['required', 'string', 'max:120'],
            'testimonials.*.store_name' => ['nullable', 'string', 'max:150'],
            'testimonials.*.existing_avatar' => ['nullable', 'string', 'max:255'],
            'testimonials.*.rating' => ['required', 'integer', 'min:1', 'max:5'],
            'testimonials.*.quote' => ['required', 'string', 'max:1000'],
            'testimonial_avatars' => ['nullable', 'array'],
            'testimonial_avatars.*' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'faqs' => ['nullable', 'array', 'max:30'],
            'faqs.*.question' => ['required', 'string', 'max:400'],
            'faqs.*.answer' => ['required', 'string', 'max:2000'],
        ];
    }
}
