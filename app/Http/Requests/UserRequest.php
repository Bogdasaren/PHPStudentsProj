<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        $account = $this->route('user');
        $email = Rule::unique('users', 'email');
        $profileEmail = Rule::unique('students', 'email');
        if ($account) {
            $email->ignore($account);
            $profileEmail->ignore($account->email, 'email');
        }

        return [
            'email' => ['required', 'email', 'max:255', $email, $profileEmail],
            'password' => [$account ? 'exclude_if:password,null' : 'required', 'string', 'max:72'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}