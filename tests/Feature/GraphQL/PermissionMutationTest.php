<?php

namespace Tests\Feature\GraphQL;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionMutationTest extends TestCase
{
    use RefreshDatabase;

    public function test_assign_permission_mutation(): void
    {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($userId: ID!, $permission: String!) {
                assignPermission(user_id: $userId, permission: $permission) {
                    id
                    name
                    permissions {
                        name
                    }
                }
            }
        ', [
            'userId' => $user->id,
            'permission' => 'edit-users',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('assignPermission', [
            'id' => (string) $user->id,
            'name' => $user->name,
            'permissions' => [
                ['name' => 'edit-users'],
            ],
        ]);
    }

    public function test_revoke_permission_mutation(): void
    {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $user->givePermissionTo($permission);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($userId: ID!, $permission: String!) {
                revokePermission(user_id: $userId, permission: $permission) {
                    id
                    name
                    permissions {
                        name
                    }
                }
            }
        ', [
            'userId' => $user->id,
            'permission' => 'edit-users',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('revokePermission', [
            'id' => (string) $user->id,
            'name' => $user->name,
            'permissions' => [],
        ]);
    }

    public function test_sync_permissions_mutation(): void
    {
        $user = User::factory()->create();
        $editPermission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $deletePermission = Permission::create(['name' => 'delete-users', 'guard_name' => 'web']);
        $createPermission = Permission::create(['name' => 'create-users', 'guard_name' => 'web']);

        $user->givePermissionTo($editPermission);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($userId: ID!, $permissions: [String!]!) {
                syncPermissions(user_id: $userId, permissions: $permissions) {
                    id
                    name
                    permissions {
                        name
                    }
                }
            }
        ', [
            'userId' => $user->id,
            'permissions' => ['create-users', 'delete-users'],
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('syncPermissions', [
            'id' => (string) $user->id,
            'name' => $user->name,
            'permissions' => [
                ['name' => 'create-users'],
                ['name' => 'delete-users'],
            ],
        ]);
    }
}
