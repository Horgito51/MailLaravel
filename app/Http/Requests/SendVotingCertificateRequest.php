<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendVotingCertificateRequest extends FormRequest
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
            'id_number' => ['required', 'string', 'max:30'],
            'process_title' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:50'],
            'institution_name' => ['required', 'string', 'max:255'],
            'voted_at' => ['required', 'date_format:Y-m-d H:i:s'],
        ];
    }
}
