<?php

namespace App\Http\Requests\Meetings;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CalendarRequest extends FormRequest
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
        //endpoint serves a week or a month view
        return [
            'from'=>['required','date'],
            'to'   => ['required', 'date', 'after_or_equal:from', 'before_or_equal:' . \Carbon\Carbon::parse($this->from)->addDays(42)->toDateString()],
        ];
    }
}
