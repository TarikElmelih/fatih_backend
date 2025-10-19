<?php

namespace App\GraphQL\Mutations\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutMutation
{
    /**
     * Logout the currently authenticated user.
     */
    public function __invoke(mixed $root, array $args): array
    {
        $user = Auth::user();

        if ($user) {
            $user->tokens()->delete();
        }

        return [
            'message' => 'Successfully logged out.',
        ];
    }
}
