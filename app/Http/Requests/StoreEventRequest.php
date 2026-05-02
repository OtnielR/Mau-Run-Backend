<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() != null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => ["required", "string"],
            "image" => ["required", "image", "mimes:jpeg,png,jpg,webp"],
            "city" => ["required", Rule::in(["Jakarta", "Yogyakarta", "Semarang", "Kendal"])],
            "type" => ["required", Rule::in(["3k", "5k", "10k", "Half Maraton", "Full Maraton"])],
            "date" => ["required", "date_format:Y-m-d"],
            "amount" => ["required", "integer"],
            "quota" => ["required", "integer"],
            "description" => ["required", "string"],
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([

            "message" => "Invalid Input field",
            "error" => $validator->getMessageBag()
        ], 400));
    }
}
