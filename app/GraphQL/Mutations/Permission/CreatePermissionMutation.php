<?php

namespace App\GraphQL\Mutations\Permission;

use App\Models\Permission;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class CreatePermissionMutation
{
    /**
     * Create a new permission.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Permission
    {
        $permission = Permission::create([
            'name' => $args['name'],
            'guard_name' => $args['guard_name'],
        ]);

        return $permission;
    }
}
