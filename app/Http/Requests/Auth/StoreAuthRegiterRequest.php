<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rules\Password;

class StoreAuthRegiterRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'confirmed',  // Verifica que "password_confirmation" coincida
                Password::min(8) // Longitud mínima
                    ->letters()  // Requiere al menos una letra
                    ->mixedCase() // Requiere mayúsculas y minúsculas
                    ->numbers()  // Requiere al menos un número
                    ->symbols()  // Requiere al menos un símbolo
                    // ->uncompromised() // Verifica que no esté comprometida en brechas conocidas
            ],
            'password_confirmation' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nombre',
            'email' => 'Correo electrónico',
            'password' => 'Contraseña',
            'password_confirmation' => 'Confirmación contraseña'
        ];
    }

    public function messages(): array
    {
        return [
            'password.required' => 'La :attribute es obligatoria',
            'password.confirmed' => 'La confirmación del campo :attribute no coincide.',
            'password.symbols' => 'La :attribute debe contener al menos un símbolo.',

            'password.min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'password.mixedCase' => 'El campo :attribute debe contener al menos una letra mayúscula y una minúscula.',
            'password.letters' => 'La :attribute debe tener al menos una letra.',
            'password.numbers' => 'El campo :attribute debe contener al menos un número.',
            'password.uncompromised' => 'La :attribute indicada ha aparecido en una filtración de datos. Elija una Contraseña diferente.',

            'email.email' => 'El :attribute debe ser una dirección de correo electrónico válida.',
            'email.unique' => 'El :attribute ya se encuentra registrado.',
            'password_confirmation.required' => 'La :attribute es obligatoria',
            '*.required' => 'El :attribute es obligatorio',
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
