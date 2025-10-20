<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Permission;
use App\Models\Role;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class RevokeRolePermissionMutation
{
    /**
     * Revoke a permission from a role.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Role
    {
        $role = Role::findByName($args['role'], 'web');
        $permission = Permission::findByName($args['permission'], 'web');

        $role->revokePermissionTo($permission);

        return $role->fresh();
    }
}
