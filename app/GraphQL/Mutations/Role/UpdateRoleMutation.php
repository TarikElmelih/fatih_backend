<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Role;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UpdateRoleMutation
{
    /**
     * Update an existing role.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Role
    {
        $role = Role::findOrFail($args['id']);

        $updateData = [];
        if (isset($args['name'])) {
            $updateData['name'] = $args['name'];
        }
        if (isset($args['guard_name'])) {
            $updateData['guard_name'] = $args['guard_name'];
        }

        if (! empty($updateData)) {
            $role->update($updateData);
        }

        return $role->fresh();
    }
}
