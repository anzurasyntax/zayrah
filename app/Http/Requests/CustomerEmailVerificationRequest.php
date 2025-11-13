<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CustomerEmailVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (!$this->route('id') || !$this->user('customer')) {
            return false;
        }

        if (!hash_equals((string) $this->route('id'), (string) $this->user('customer')->getKey())) {
            return false;
        }

        if (!hash_equals((string) $this->route('hash'), sha1($this->user('customer')->getEmailForVerification()))) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * Fulfill the email verification request.
     */
    public function fulfill(): void
    {
        if (!$this->user('customer')->hasVerifiedEmail()) {
            $this->user('customer')->markEmailAsVerified();

            event(new Verified($this->user('customer')));
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        return;
    }
}
