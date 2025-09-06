<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        Validator::make(
            $input,
            [
                'name'  => ['required','string','max:255'],
                'email' => ['required','string','email','max:255', Rule::unique(User::class, 'email')],

                'password' => ['required','string','bail', Password::min(8)],
                'password_confirmation' => ['required_with:password','same:password'],
            ],
            [
                'name.required'  => 'お名前を入力してください',
                'email.required' => 'メールアドレスを入力してください',
                'email.email'    => 'メールアドレスの形式が正しくありません',

                'password.required' => 'パスワードを入力してください',
                'password.min'      => 'パスワードは8文字以上で入力してください',

                'password_confirmation.required_with' => '確認用パスワードを入力してください',
                'password_confirmation.same'          => 'パスワードと一致しません',
            ]
        )->validate();

        return User::create([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}