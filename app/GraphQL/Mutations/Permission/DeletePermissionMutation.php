<?php

namespace App\GraphQL\Mutations\Permission;

use App\Models\Permission;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class DeletePermissionMutation
{
    /**
     * Delete a permission.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): bool
    {
        $permission = Permission::findOrFail($args['id']);

        // Remove the permission from all users and roles before deleting
        $permission->users()->detach();
        $permission->roles()->detach();

        // Delete the permission
        $permission->delete();

        return true;
    }
}
