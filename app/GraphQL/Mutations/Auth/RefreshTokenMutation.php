<?php

namespace App\GraphQL\Mutations\Auth;

use Illuminate\Support\Facades\Auth;

class RefreshTokenMutation
{
    /**
     * Refresh the current user's token.
     */
    public function __invoke(mixed $root, array $args): array
    {
        $user = Auth::user();

        // Delete all tokens for the user
        $user->tokens()->delete();

        // Create a new token
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ];
    }
}
