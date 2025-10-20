<?php

namespace App\GraphQL\Mutations;

use App\Models\Currency;
use Illuminate\Validation\ValidationException;

class CreateCurrencyMutation
{
    public function createCurrency($rootValue, array $args): Currency
    {
        $input = $args['input'];

        $validator = validator($input, Currency::rules());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return Currency::create($input);
    }
}
