<?php

namespace App\Http\Requests\Book;

use Illuminate\Validation\Rule;

class UpdateBookRequest extends StoreBookRequest
{
    protected $errorBag = 'updateBook';

    protected function prepareForValidation(): void
    {
        $this->merge([
            'edit_book_id' => $this->route('book')->getKey(),
        ]);
    }

    public function rules(): array
    {
        $rules = parent::rules();

        $rules['author'][] = 'regex:/[^,\s]/u';

        $rules['isbn'] = [
            'required',
            'digits:13',
            Rule::unique('books', 'isbn')
                ->ignore($this->route('book')),
        ];

        $rules['cover'] = [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ];

        return $rules;
    }
}