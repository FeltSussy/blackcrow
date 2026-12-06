<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreArticleRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['string', 'required', 'max:255'],
            'content' => ['string', 'required', 'max:3000'],
            'cover_index' => ['integer', 'min:0', 'required_with:images'],
            'images' => ['array', 'between:0,10', 'required_with:cover_index'],
            'images.*' => [
                'image',
                'mimes:jpeg,png,webp',
                'min:1',
                'max:20480',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Название новости обязательно к заполнению',
            'content.required' => 'Содержание новости обязательно к заполнению',
            //...
        ];
    }

    public function after(): array
    {
        $images = $this->file('images');
        $cover = $this->input('cover_index');

        if (!isset($images) && !isset($cover)) {
            return [];
        }

        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->coverIsInvalid()) {
                    $validator->errors()->add(
                        'cover_index',
                        'Обложка не соответствует загруженным фото',
                    );
                }
            }
        ];
    }

    private function coverIsInvalid(): bool
    {
        $requestParams = $this->all();

        return !array_key_exists($requestParams['cover_index'], $requestParams['images']);
    }
}
