<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'name'     => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            'login'    => ['required', 'string', 'min:6', 'max:40', 'regex:/^[a-zA-Z0-9_]+$/', Rule::unique('users', 'login')],
            'email'    => $this->emailRules(),
            'phone'    => ['required', 'string', 'regex:/^\+7\s\(\d{3}\)\s\d{3}-\d{2}-\d{2}$/'],
            'password' => [$this->passwordRules(),"min:8"],
        ], [
            'name.required'     => 'Укажите ФИО.',
            'name.min'          => 'ФИО должно содержать не менее 2 символов.',
            'name.regex'        => 'ФИО может содержать только буквы, пробелы и дефисы.',
            'login.required'    => 'Укажите логин.',
            'login.min'         => 'Логин должен содержать не менее 3 символов.',
            'login.max'         => 'Логин не должен превышать 40 символов.',
            'login.regex'       => 'Логин может содержать только латинские буквы, цифры и символ подчёркивания.',
            'login.unique'      => 'Этот логин уже занят.',
            'email.required'    => 'Укажите email.',
            'email.email'       => 'Введите корректный email-адрес.',
            'email.unique'      => 'Этот email уже зарегистрирован.',
            'phone.required'    => 'Укажите номер телефона.',
            'phone.regex'       => 'Введите телефон в формате +7 (999) 000-00-00.',
            'password.required' => 'Укажите пароль.',
            'password.confirmed' => 'Пароли не совпадают.',
        ])->validate();

        return User::create([
            'name'     => $input['name'],
            'login'    => $input['login'],
            'email'    => $input['email'],
            'phone'    => $input['phone'],
            'password' => $input['password'],
        ]);
    }
}
