<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OutgoingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'day' => ['required', 'integer', 'min:1', 'max:31'],
            'title' => ['required', 'string', 'max:255'],
            'cost' => ['required', 'numeric', 'min:0.01'],
            'category' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('user_id', $this->user()->id)],
        ];
    }
}
