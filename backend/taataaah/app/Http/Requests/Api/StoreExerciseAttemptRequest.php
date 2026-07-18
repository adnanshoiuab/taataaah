<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreExerciseAttemptRequest extends FormRequest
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
            'child_session_id' => ['required', 'exists:child_sessions,id'],
            'exercise_id' => ['required', 'exists:exercises,id'],
            'exercise_option_id' => ['required', 'exists:exercise_options,id'],
            'time_taken_seconds' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
