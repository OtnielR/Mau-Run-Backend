<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class AuthRegisterRequest extends FormRequest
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

            "phone_number" => ["required", "string"],
            "name" => ["required", "string"],
            "email" => ["required", "email"],
            "password" => ["required", "string"],
            "role" => ["required", Rule::in(["admin", "peserta"])],
            "gender" => ["required", Rule::in(["Laki-laki", "Perempuan"])],
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([

            "message" => "Invalid Input field"
        ], 400));
    }
}
