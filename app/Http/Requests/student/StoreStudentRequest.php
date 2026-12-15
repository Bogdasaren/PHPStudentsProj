<?php

namespace App\Http\Requests\student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function rules(): array
    {
        $account = $this->route('student');
        $email = Rule::unique('users', 'email');
        $profileEmail = Rule::unique('students', 'email');
        if ($account) {
            $email->ignore($account);
            $profileEmail->ignore($account->email, 'email');
        }

        return [
            'email' => ['required', 'email', 'max:255', $email, $profileEmail],
            'password' => [$account ? 'exclude_if:password,null' : 'required', 'string', 'max:72'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'is_active' => ['required', 'boolean'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
        ];
    }
}