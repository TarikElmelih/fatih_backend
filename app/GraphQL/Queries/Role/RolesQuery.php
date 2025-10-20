<?php

namespace App\GraphQL\Queries\Role;

use App\Models\Role;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class RolesQuery
{
    /**
     * List all roles.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        return Role::with(['permissions', 'users'])->get();
    }
}
