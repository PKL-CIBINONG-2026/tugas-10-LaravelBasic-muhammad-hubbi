<?php

namespace App\Http\Requests;

use App\Rules\NoBadWords;
use App\Rules\NoHTMLSyntax;
use App\Rules\NoSqlStatement;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ValidateCategoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:30', new NoBadWords, new NoSqlStatement, new NoHTMLSyntax],
            'description' => ['required', 'string', new NoBadWords, new NoSqlStatement, new NoHTMLSyntax],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'description.required' => 'Deskripsi wajib diisi',
        ];
    }
}
