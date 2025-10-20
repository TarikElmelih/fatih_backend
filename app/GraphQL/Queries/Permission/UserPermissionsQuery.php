<?php

namespace App\GraphQL\Queries\Permission;

use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserPermissionsQuery
{
    /**
     * Get user's permissions.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = User::findOrFail($args['user_id']);

        return $user->getAllPermissions();
    }
}
