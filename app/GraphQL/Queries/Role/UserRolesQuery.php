<?php

namespace App\GraphQL\Queries\Role;

use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserRolesQuery
{
    /**
     * Get user's roles.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = User::findOrFail($args['user_id']);

        return $user->roles()->with('permissions')->get();
    }
}
