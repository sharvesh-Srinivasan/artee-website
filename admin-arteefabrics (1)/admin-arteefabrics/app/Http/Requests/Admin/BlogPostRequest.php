<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class BlogPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $blogPost = $this->route('blogPost');
        $blogPostId = $blogPost ? $blogPost->id : null;

        $rules = [
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('blog_posts')->ignore($blogPostId),
                'regex:/^[a-z0-9-]+$/',
            ],
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',

            // Featured image fields
            'media_id' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'integer',
                'exists:media,id',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $media = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($value);
                        if (!$media || !str_starts_with($media->mime_type, 'image/')) {
                            $fail('The selected media must be an image.');
                        }
                    }
                },
            ],
            'featured_alt_text' => 'nullable|string|max:255',
            'featured_caption' => 'nullable|string|max:500',

            // Gallery fields
            'gallery_media_ids' => 'nullable|array',
            'gallery_media_ids.*' => 'integer|exists:media,id',
            'gallery_alt_text' => 'nullable|array',
            'gallery_alt_text.*' => 'nullable|string|max:255',
            'gallery_caption' => 'nullable|array',
            'gallery_caption.*' => 'nullable|string|max:500',

            // Categories
            'categories' => 'nullable|array',
            'categories.*' => 'exists:blog_categories,id'
        ];

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The blog post title is required.',
            'content.required' => 'The blog post content is required.',
            'slug.required' => 'The blog post slug is required.',
            'slug.unique' => 'This slug is already in use. Please choose a different one.',
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'media_id.required' => 'Please select a featured image for the blog post.',
            'media_id.exists' => 'The selected image does not exist.',
            'gallery_media_ids.*.exists' => 'One or more selected gallery images do not exist.',
            'status.required' => 'Please select a status for the blog post.',
            'status.in' => 'The selected status is invalid.',
            'categories.*.exists' => 'One or more selected categories are invalid.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'media_id' => 'featured image',
            'published_at' => 'publish date',
            'featured_alt_text' => 'featured image alt text',
            'featured_caption' => 'featured image caption',
            'gallery_media_ids' => 'gallery images',
            'gallery_alt_text' => 'gallery alt texts',
            'gallery_caption' => 'gallery captions',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert empty strings to null for nullable fields
        $this->merge([
            'excerpt' => $this->excerpt === '' ? null : $this->excerpt,
            'published_at' => $this->published_at === '' ? null : $this->published_at,
            'media_id' => $this->media_id && is_string($this->media_id) ? (int) $this->media_id : $this->media_id,
            'slug' => $this->slug ? Str::slug($this->slug) : null,
        ]);
    }
}