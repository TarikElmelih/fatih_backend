<?php

namespace App\GraphQL\Resolvers\User;

use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserHasPermissionResolver
{
    /**
     * Check if user has a specific permission.
     */
    public function __invoke(User $user, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): bool
    {
        return $user->hasPermissionTo($args['permission']);
    }
}
