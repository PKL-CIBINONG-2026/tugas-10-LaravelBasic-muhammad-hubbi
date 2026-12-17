<?php

namespace App\Http\Requests;

use App\Rules\NoBadWords;
use App\Rules\NoHTMLSyntax;
use App\Rules\NoSqlStatement;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ValidatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:50', new NoBadWords, new NoSqlStatement, new NoHTMLSyntax],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string', new NoBadWords, new NoSqlStatement, new NoHTMLSyntax],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul harus diisi',
            'title.max' => 'Judul tidak boleh lebih dari 50',
            'category_id.exists' => 'Kategori tidak ditemukan',
            'content.exists' => 'Konten harus di isi',
        ];
    }
}
