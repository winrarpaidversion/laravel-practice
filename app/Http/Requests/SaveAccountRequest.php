<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $account = $this->route('student') ?? $this->route('user');
        $updating = $account instanceof User;
        $email = Rule::unique(User::class, 'email');

        if ($updating) {
            $email->ignore($account);
        }

        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [...$presence, 'string', 'max:255'],
            'email' => [...$presence, 'string', 'email', 'max:255', $email],
            'password' => [
                'bail',
                $updating ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
                static function (string $attribute, mixed $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('Пароль должен занимать не более 72 байт.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя.',
            'name.string' => 'Имя должно быть строкой.',
            'name.max' => 'Имя должно содержать не более 255 символов.',
            'email.required' => 'Введите эл. почту.',
            'email.string' => 'Эл. почта должна быть строкой.',
            'email.email' => 'Введите корректный адрес эл. почты.',
            'email.max' => 'Адрес должен содержать не более 255 символов.',
            'email.unique' => 'Этот адрес эл. почты уже используется.',
            'password.required' => 'Введите пароль.',
            'password.string' => 'Пароль должен быть строкой.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
        ];
    }
}
