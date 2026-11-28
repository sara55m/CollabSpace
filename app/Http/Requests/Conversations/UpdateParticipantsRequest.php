<?php

namespace App\Http\Requests\Conversations;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParticipantsRequest extends FormRequest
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
        $conversation=$this->route('conversation');

        return [
            'participant_ids'=>['required','array','min:1','max:49'],

            'participant_ids.*'=>[
                'bail','integer','distinct',
                Rule::exists('project_user','user_id')
                ->where('project_id',$conversation->project_id)
                ],
        ];
    }

    public function messages(): array
    {
        return [
            'participant_ids.*.exists' => __('messages.users_not_in_project'),
        ];
    }
}
