<?php

namespace Tests\Feature\GraphQL;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMutationTest extends TestCase
{
    use RefreshDatabase;

    public function test_assign_role_mutation(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($userId: ID!, $role: String!) {
                assignRole(user_id: $userId, role: $role) {
                    id
                    name
                    roles {
                        name
                    }
                }
            }
        ', [
            'userId' => $user->id,
            'role' => 'admin',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('assignRole', [
            'id' => (string) $user->id,
            'name' => $user->name,
            'roles' => [
                ['name' => 'admin'],
            ],
        ]);
    }

    public function test_revoke_role_mutation(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $user->assignRole($role);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($userId: ID!, $role: String!) {
                revokeRole(user_id: $userId, role: $role) {
                    id
                    name
                    roles {
                        name
                    }
                }
            }
        ', [
            'userId' => $user->id,
            'role' => 'admin',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('revokeRole', [
            'id' => (string) $user->id,
            'name' => $user->name,
            'roles' => [],
        ]);
    }

    public function test_sync_roles_mutation(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::create(['name' => 'user', 'guard_name' => 'web']);
        $moderatorRole = Role::create(['name' => 'moderator', 'guard_name' => 'web']);

        $user->assignRole($adminRole);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($userId: ID!, $roles: [String!]!) {
                syncRoles(user_id: $userId, roles: $roles) {
                    id
                    name
                    roles {
                        name
                    }
                }
            }
        ', [
            'userId' => $user->id,
            'roles' => ['moderator', 'user'],
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('syncRoles', [
            'id' => (string) $user->id,
            'name' => $user->name,
            'roles' => [
                ['name' => 'moderator'],
                ['name' => 'user'],
            ],
        ]);
    }

    public function test_give_role_permission_mutation(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($role: String!, $permission: String!) {
                giveRolePermission(role: $role, permission: $permission) {
                    name
                    permissions {
                        name
                    }
                }
            }
        ', [
            'role' => 'admin',
            'permission' => 'edit-users',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('giveRolePermission', [
            'name' => 'admin',
            'permissions' => [
                ['name' => 'edit-users'],
            ],
        ]);
    }

    public function test_revoke_role_permission_mutation(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($role: String!, $permission: String!) {
                revokeRolePermission(role: $role, permission: $permission) {
                    name
                    permissions {
                        name
                    }
                }
            }
        ', [
            'role' => 'admin',
            'permission' => 'edit-users',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('revokeRolePermission', [
            'name' => 'admin',
            'permissions' => [],
        ]);
    }
}
