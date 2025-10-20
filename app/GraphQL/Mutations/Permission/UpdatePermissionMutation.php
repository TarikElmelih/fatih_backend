<?php

namespace App\GraphQL\Mutations\Permission;

use App\Models\Permission;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UpdatePermissionMutation
{
    /**
     * Update an existing permission.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Permission
    {
        $permission = Permission::findOrFail($args['id']);

        $updateData = [];
        if (isset($args['name'])) {
            $updateData['name'] = $args['name'];
        }
        if (isset($args['guard_name'])) {
            $updateData['guard_name'] = $args['guard_name'];
        }

        if (! empty($updateData)) {
            $permission->update($updateData);
        }

        return $permission->fresh();
    }
}
