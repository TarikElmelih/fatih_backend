<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Role;
use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class AssignRoleMutation
{
    /**
     * Assign a role to a user.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): User
    {
        $user = User::findOrFail($args['user_id']);
        $role = Role::findByName($args['role'], 'web');

        $user->assignRole($role);

        return $user->fresh();
    }
}
