<?php

namespace App\GraphQL\Mutations\Permission;

use App\Models\Permission;
use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class RevokePermissionMutation
{
    /**
     * Revoke a permission from a user.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): User
    {
        $user = User::findOrFail($args['user_id']);
        $permission = Permission::findByName($args['permission'], 'web');

        $user->revokePermissionTo($permission);

        return $user->fresh();
    }
}
