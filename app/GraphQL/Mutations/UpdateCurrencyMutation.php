<?php

namespace App\GraphQL\Mutations;

use App\Models\Currency;
use Illuminate\Validation\ValidationException;

class UpdateCurrencyMutation
{
    public function updateCurrency($rootValue, array $args): Currency
    {
        $currency = Currency::findOrFail($args['id']);
        $input = $args['input'];

        $validator = validator($input, Currency::updateRules($currency->id));

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $currency->update($input);

        return $currency->fresh();
    }
}
