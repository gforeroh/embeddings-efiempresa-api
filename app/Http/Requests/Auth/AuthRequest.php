<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rules\Password;

class AuthRequest extends FormRequest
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
            'email' => 'required|string|email|min:3',
            'password' => 'required',
            'expires_in_mins' => 'nullable|integer|min:1',
            // 'password' => [
            //     'required',
            //     'confirmed',  // Verifica que "password_confirmation" coincida
            //     Password::min(8) // Longitud mínima
            //         ->letters()  // Requiere al menos una letra
            //         ->mixedCase() // Requiere mayúsculas y minúsculas
            //         ->numbers()  // Requiere al menos un número
            //         ->symbols()  // Requiere al menos un símbolo
            //         ->uncompromised() // Verifica que no esté comprometida en brechas conocidas
            // ],
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'Correo electrónico',
            'password' => 'Contraseña',
            'expires_in_mins' => 'minutos de expiración del token',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El :attribute es obligatorio',
            'email.email' => 'El :attribute debe ser una dirección de correo electrónico válida.',
            'email.min' => 'El :attribute debe tener al menos :min caracteres.',
            'password.required' => 'La contraseña es obligatoria',
            'expires_in_mins.integer' => 'El campo de :attribute debe ser un número',
            'expires_in_mins.min' => 'El campo de :attribute debe ser mayor a :min',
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
