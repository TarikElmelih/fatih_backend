<?php

namespace App\GraphQL\Queries\Permission;

use App\Models\Permission;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class PermissionsQuery
{
    /**
     * List all permissions.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        return Permission::with(['roles', 'users'])->get();
    }
}
