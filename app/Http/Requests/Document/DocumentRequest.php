<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class DocumentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pdf' => 'required|file|mimes:pdf|max:20480', // 20 MB
        ];
    }

    public function attributes(): array
    {
        return [
            'pdf' => 'Archivo pdf'
        ];
    }

    public function messages(): array
    {
        return [
            'pdf.required' => 'El :attribute es obligatorio',
            'pdf.mimes' => 'El archivo no es un formato permitido',
            'pdf.max' => 'El :attribute excede el tamaño permitido',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success'   => false,
            'message'   => 'Errores de validación',
            'data'      => $validator->errors()
        ], 422));
    }
}
