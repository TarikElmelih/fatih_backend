<?php

namespace App\GraphQL\Mutations;

use App\Models\Currency;

class DeleteCurrencyMutation
{
    public function deleteCurrency($rootValue, array $args): Currency
    {
        $currency = Currency::findOrFail($args['id']);
        $currency->delete();

        return $currency;
    }
}
