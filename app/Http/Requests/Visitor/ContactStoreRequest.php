<?php

namespace App\Http\Requests\Visitor;

use Illuminate\Foundation\Http\FormRequest;

class ContactStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D+/', '', (string) $this->input('phone', ''));

        $this->merge([
            'firstName' => trim((string) $this->input('firstName', '')),
            'lastName' => trim((string) $this->input('lastName', '')),
            'email' => strtolower(trim((string) $this->input('email', ''))),
            'phone' => $phone,
            'subject' => trim((string) $this->input('subject', '')),
            'message' => trim((string) $this->input('message', '')),
        ]);
    }

    public function rules(): array
    {
        $nameRule = ['required', 'string', 'min:2', 'max:100', 'regex:/^[\p{L}\p{M}\'\x{2019}.\-\s]+$/u'];

        $rules = [
            'firstName' => $nameRule,
            'lastName' => $nameRule,
            'email' => ['required', 'email:filter', 'max:150'],
            'phone' => ['required', 'digits_between:10,15'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];

        if ($this->recaptchaEnabled()) {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        } else {
            $rules['g-recaptcha-response'] = ['nullable', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'firstName.required' => 'Please enter your first name.',
            'firstName.min' => 'First name must be at least 2 characters.',
            'firstName.regex' => 'First name may only contain letters, spaces, hyphens, and apostrophes.',
            'lastName.required' => 'Please enter your last name.',
            'lastName.min' => 'Last name must be at least 2 characters.',
            'lastName.regex' => 'Last name may only contain letters, spaces, hyphens, and apostrophes.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'phone.digits_between' => 'Enter a valid phone number (10–15 digits).',
            'subject.required' => 'Please enter a subject.',
            'subject.min' => 'Subject must be at least 3 characters.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Message must be at least 10 characters.',
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ];
    }

    public function attributes(): array
    {
        return [
            'firstName' => 'first name',
            'lastName' => 'last name',
            'g-recaptcha-response' => 'reCAPTCHA',
        ];
    }

    public function recaptchaEnabled(): bool
    {
        return filled(config('services.recaptcha.site_key'))
            && filled(config('services.recaptcha.secret_key'));
    }
}
