<?php

namespace App\Http\Requests;

class WishlistRequest extends OutgoingRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        unset($rules['day']);

        return [
            ...$rules,
            'priority' => ['required', 'integer'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }
}
