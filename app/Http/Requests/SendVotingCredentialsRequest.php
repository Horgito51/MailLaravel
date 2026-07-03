<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendVotingCredentialsRequest extends FormRequest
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
            'recipient_email' => ['required', 'email:rfc', 'max:255'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'process_title' => ['required', 'string', 'max:255'],
            'voting_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'string', 'max:20'],
            'end_time' => ['required', 'string', 'max:20'],
            'system_url' => ['required', 'url', 'max:2048'],
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:100'],
            'support_emails' => ['sometimes', 'array'],
            'support_emails.*' => ['required', 'email:rfc', 'max:255'],
        ];
    }
}
