<?php

namespace App\GraphQL\Resolvers\User;

use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserPermissionsResolver
{
    /**
     * Resolve user's permissions.
     */
    public function __invoke(User $user, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        return $user->getAllPermissions();
    }
}
