<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'author' => [
                'required',
                'string',
                'max:255',
            ],
            'publisher' => [
                'required',
                'string',
                'max:255',
            ],
            'publication' => [
                'required',
                'integer',
                'between:1000,2099',
            ],
            'isbn' => [
                'required',
                'digits:13',
                'unique:books,isbn',
            ],
            'category' => [
                'required',
                'integer',
                'exists:categories,id_category',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'cover' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The book title must be filled in!',
            'author.required' => 'Author must be filled in!',
            'publisher.required' => 'Publisher must be filled in!',

            'publication.required' => 'Publication year is required.',
            'publication.integer' => 'The year must be a number!',
            'publication.between' => 'The year must be between 1000 and 2099.',

            'isbn.required' => 'ISBN must be filled in!',
            'isbn.digits' => 'ISBN must consist of 13 digits.',
            'isbn.unique' => 'This ISBN is already registered.',

            'category.required' => 'Choose a book category!',
            'category.exists' => 'The selected category does not exist.',

            'cover.required' => 'Upload the book cover!',
            'cover.image' => 'The cover must be an image.',
            'cover.mimes' => 'The cover must be JPG, JPEG, PNG, or WEBP.',
            'cover.max' => 'The cover must not exceed 2 MB.',

            'quantity.required' => 'Quantity must be filled in!',
            'quantity.integer' => 'Quantity must be a number.',
            'quantity.min' => 'Quantity must be at least 1.',
        ];
    }
}