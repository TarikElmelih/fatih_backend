<?php

namespace App\GraphQL\Mutations\Permission;

use App\Models\Permission;
use App\Models\User;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class SyncPermissionsMutation
{
    /**
     * Sync user permissions (replace all permissions with the provided ones).
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): User
    {
        $user = User::findOrFail($args['user_id']);

        // Validate permissions if provided
        if (isset($args['permissions']) && is_array($args['permissions'])) {
            foreach ($args['permissions'] as $permissionName) {
                if (! Permission::where('name', $permissionName)->where('guard_name', 'web')->exists()) {
                    throw new \Exception("Permission '{$permissionName}' does not exist for guard 'web'.");
                }
            }
        }

        $permissions = collect($args['permissions'])->map(fn ($permissionName) => Permission::findByName($permissionName, 'web'));

        $user->syncPermissions($permissions);

        return $user->fresh();
    }
}
