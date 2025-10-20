<?php

namespace App\GraphQL\Queries\User;

use Illuminate\Support\Facades\Auth;

class MeQuery
{
    /**
     * Get the currently authenticated user.
     */
    public function __invoke(mixed $root, array $args): mixed
    {
        return Auth::user();
    }
}
