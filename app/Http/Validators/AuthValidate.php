<?php

namespace App\Http\Validators;

use Illuminate\Support\Facades\Validator;

class AuthValidator
{
    public static function SignIn($request)
    {
        return Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6|max:15',
        ]);
    }

    public static function SignUp($request)
    {
        return Validator::make($request->all(), [
            'full_name' => 'required',
            'username' => 'required|unique:users,username',
            'personal_number' => 'required|unique:users,personal_number',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|max:15',
        ]);
    }
}