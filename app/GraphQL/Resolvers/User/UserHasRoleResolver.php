<?php

namespace App\GraphQL\Resolvers\User;

use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserHasRoleResolver
{
    /**
     * Check if user has a specific role.
     */
    public function __invoke(User $user, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): bool
    {
        return $user->hasRole($args['role']);
    }
}
