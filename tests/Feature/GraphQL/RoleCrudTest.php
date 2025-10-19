<?php

namespace Tests\Feature\GraphQL;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_role_mutation(): void
    {
        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($name: String!, $guardName: String!) {
                createRole(name: $name, guard_name: $guardName) {
                    id
                    name
                    guard_name
                    created_at
                    updated_at
                }
            }
        ', [
            'name' => 'admin',
            'guardName' => 'web',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('createRole', [
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $this->assertDatabaseHas('roles', [
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
    }

    public function test_create_role_with_permissions_mutation(): void
    {
        $editPermission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $deletePermission = Permission::create(['name' => 'delete-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($name: String!, $guardName: String!, $permissions: [String!]) {
                createRole(name: $name, guard_name: $guardName, permissions: $permissions) {
                    id
                    name
                    guard_name
                    permissions {
                        name
                    }
                }
            }
        ', [
            'name' => 'admin',
            'guardName' => 'web',
            'permissions' => ['edit-users', 'delete-users'],
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('createRole', [
            'name' => 'admin',
            'guard_name' => 'web',
            'permissions' => [
                ['name' => 'edit-users'],
                ['name' => 'delete-users'],
            ],
        ]);
    }

    public function test_update_role_mutation(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!, $name: String, $guardName: String) {
                updateRole(id: $id, name: $name, guard_name: $guardName) {
                    id
                    name
                    guard_name
                }
            }
        ', [
            'id' => (string) $role->id,
            'name' => 'super-admin',
            'guardName' => 'api',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('updateRole', [
            'id' => (string) $role->id,
            'name' => 'super-admin',
            'guard_name' => 'api',
        ]);

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'super-admin',
            'guard_name' => 'api',
        ]);
    }

    public function test_update_role_partial_mutation(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!, $name: String) {
                updateRole(id: $id, name: $name) {
                    id
                    name
                    guard_name
                }
            }
        ', [
            'id' => (string) $role->id,
            'name' => 'super-admin',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('updateRole', [
            'id' => (string) $role->id,
            'name' => 'super-admin',
            'guard_name' => 'web', // Should remain unchanged
        ]);
    }

    public function test_delete_role_mutation(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!) {
                deleteRole(id: $id)
            }
        ', [
            'id' => (string) $role->id,
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('deleteRole', true);

        $this->assertDatabaseMissing('roles', [
            'id' => $role->id,
        ]);
    }

    public function test_create_role_validation(): void
    {
        // Test unique name validation
        Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($name: String!, $guardName: String!) {
                createRole(name: $name, guard_name: $guardName) {
                    id
                    name
                }
            }
        ', [
            'name' => 'admin', // Duplicate name
            'guardName' => 'web',
        ]);

        $response->assertGraphQLErrorMessage('The name has already been taken.');
    }

    public function test_update_role_validation(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!, $name: String) {
                updateRole(id: $id, name: $name) {
                    id
                    name
                }
            }
        ', [
            'id' => '999', // Non-existent ID
            'name' => 'super-admin',
        ]);

        $response->assertGraphQLErrorMessage('The selected id is invalid.');
    }

    public function test_delete_role_validation(): void
    {
        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!) {
                deleteRole(id: $id)
            }
        ', [
            'id' => '999', // Non-existent ID
        ]);

        $response->assertGraphQLErrorMessage('The selected id is invalid.');
    }
}
