<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Role;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class DeleteRoleMutation
{
    /**
     * Delete a role.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): bool
    {
        $role = Role::findOrFail($args['id']);

        // Remove the role from all users before deleting
        $role->users()->detach();

        // Delete the role
        $role->delete();

        return true;
    }
}
