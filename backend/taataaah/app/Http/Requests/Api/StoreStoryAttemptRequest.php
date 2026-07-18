<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreStoryAttemptRequest extends FormRequest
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
            'story_id' => ['required', 'exists:stories,id'],
            'story_question_id' => ['required', 'exists:story_questions,id'],
            'story_answer_id' => ['required', 'exists:story_answers,id'],
            'time_taken_seconds' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
