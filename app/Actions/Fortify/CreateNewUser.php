<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'nome' => ['required', 'string', 'max:255'],
            'nascimento' => ['required', 'string', 'max:10'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'cpf' => ['required', 'string', 'max:14'],
            'crp' => ['required', 'string', 'max:7'],
            'telefone' => ['required', 'string', 'max:16'],
            'cidade' => ['required', 'string'],
            'estado' => ['required', 'string'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return User::create([
            'name' => $input['nome'],
            'birthdate' => $input['nascimento'],
            'email' => $input['email'],
            'cpf' => $input['cpf'],
            'crp' => $input['crp'],
            'phone' => $input['telefone'],
            'city' => $input['cidade'],
            'country' => $input['estado'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
