<?php

namespace App\GraphQL\Mutations\Role;

use App\Models\Permission;
use App\Models\Role;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class CreateRoleMutation
{
    /**
     * Create a new role.
     */
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Role
    {
        // Validate permissions if provided
        if (isset($args['permissions']) && is_array($args['permissions'])) {
            foreach ($args['permissions'] as $permissionName) {
                if (! Permission::where('name', $permissionName)->where('guard_name', $args['guard_name'])->exists()) {
                    throw new \Exception("Permission '{$permissionName}' does not exist for guard '{$args['guard_name']}'.");
                }
            }
        }

        $role = Role::create([
            'name' => $args['name'],
            'guard_name' => $args['guard_name'],
        ]);

        // Assign permissions if provided
        if (isset($args['permissions']) && is_array($args['permissions']) && ! empty($args['permissions'])) {
            $permissions = collect($args['permissions'])->map(fn ($permissionName) => Permission::findByName($permissionName, $args['guard_name']));
            $role->syncPermissions($permissions);
        }

        return $role->fresh();
    }
}
