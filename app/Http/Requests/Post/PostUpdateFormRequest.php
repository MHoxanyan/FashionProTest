<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class PostUpdateFormRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:posts,id'],
            'user_id' => ['integer', 'exists:users,id'],
            'content' => ['string'],
        ];
    }

    public function prepareForValidation(): void {
        $this->merge([
            'id' => $this->route('post'),
        ]);
    }
}
