<?php

namespace App\Http\Requests\Meetings;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
        $me = $this->user()->id;

        //if project_id is provided, then guest_ids must be an array of user ids that are members of the project,otherwise it must be an array of users that have shared projects with the organizer
        $guestRule = $this->filled('project_id')
            ? Rule::exists('project_user', 'user_id')
                ->where('project_id', (int) $this->input('project_id'))
            : Rule::exists('project_user', 'user_id')
                ->whereIn('project_id', fn ($q) => $q
                    ->select('project_id')
                    ->from('project_user')
                    ->where('user_id', $me));

        return [
            'project_id' => ['nullable',Rule::exists('project_user','project_id')->where('user_id',$me)],
            'title' => ['required','string','max:255'],
            'starts_at' => ['required','date','after:now'],
            'duration_minutes' => ['required','integer','min:15'],
            'note' => ['nullable','string','max:1000'],
            'join_url' => ['nullable','url','max:2048'],

            'guest_ids' => ['required','array'],

            'guest_ids.*'=>['bail','integer','distinct',Rule::notIn([$me]),$guestRule],
        ];
    }

    public function messages(): array
    {
        return [
            'project_id.exists'   => __('messages.not_a_project_member'),
            'guest_ids.*.exists'  => $this->filled('project_id')
                ? __('messages.users_not_in_project')
                : __('messages.guests_not_in_shared_project'),
        ];
    }
}
