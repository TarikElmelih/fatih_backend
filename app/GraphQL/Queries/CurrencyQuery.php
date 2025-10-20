<?php

namespace App\GraphQL\Queries;

use App\Models\Currency;

class CurrencyQuery
{
    public function currencies(): array
    {
        return Currency::orderBy('name')->get()->toArray();
    }

    public function currency($rootValue, array $args): ?Currency
    {
        return Currency::find($args['id']);
    }
}
