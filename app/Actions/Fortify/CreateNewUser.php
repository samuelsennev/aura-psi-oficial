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
            'data_nascimento' => ['required', 'string', 'max:10'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            // 'cpf' => ['required', 'string', 'max:14'],
            // 'crp' => ['required', 'string', 'max:7'],
            'telefone' => ['required', 'string', 'max:16'],
            'cidade' => ['required', 'string'],
            'estado' => ['required', 'string'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $fake_cpf = "000.000.000-00";
        $fake_crp = "0000000";

        return User::create([
            'nome' => $input['nome'],
            'data_nascimento' => $input['data_nascimento'],
            'email' => $input['email'],
            // 'cpf' => $input['cpf'],
            // 'crp' => $input['crp'],
            'cpf' => $fake_cpf,
            'crp' => $fake_crp,
            'celular' => $input['telefone'],
            'cidade' => $input['cidade'],
            'estado' => $input['estado'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
