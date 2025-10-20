<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Role;
use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class SyncRolesMutation
{
    /**
     * Sync user roles (replace all roles with the provided ones).
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): User
    {
        $user = User::findOrFail($args['user_id']);

        // Validate roles if provided
        if (isset($args['roles']) && is_array($args['roles'])) {
            foreach ($args['roles'] as $roleName) {
                if (! Role::where('name', $roleName)->where('guard_name', 'web')->exists()) {
                    throw new \Exception("Role '{$roleName}' does not exist for guard 'web'.");
                }
            }
        }

        $roles = collect($args['roles'])->map(fn ($roleName) => Role::findByName($roleName, 'web'));

        $user->syncRoles($roles);

        return $user->fresh();
    }
}
