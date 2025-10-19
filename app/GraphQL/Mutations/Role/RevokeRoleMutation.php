<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Role;
use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class RevokeRoleMutation
{
    /**
     * Revoke a role from a user.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): User
    {
        $user = User::findOrFail($args['user_id']);
        $role = Role::findByName($args['role'], 'web');

        $user->removeRole($role);

        return $user->fresh();
    }
}
