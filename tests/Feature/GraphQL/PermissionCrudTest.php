<?php

namespace Tests\Feature\GraphQL;

use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_permission_mutation(): void
    {
        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($name: String!, $guardName: String!) {
                createPermission(name: $name, guard_name: $guardName) {
                    id
                    name
                    guard_name
                    created_at
                    updated_at
                }
            }
        ', [
            'name' => 'edit-users',
            'guardName' => 'web',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('createPermission', [
            'name' => 'edit-users',
            'guard_name' => 'web',
        ]);

        $this->assertDatabaseHas('permissions', [
            'name' => 'edit-users',
            'guard_name' => 'web',
        ]);
    }

    public function test_update_permission_mutation(): void
    {
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!, $name: String, $guardName: String) {
                updatePermission(id: $id, name: $name, guard_name: $guardName) {
                    id
                    name
                    guard_name
                }
            }
        ', [
            'id' => (string) $permission->id,
            'name' => 'update-users',
            'guardName' => 'api',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('updatePermission', [
            'id' => (string) $permission->id,
            'name' => 'update-users',
            'guard_name' => 'api',
        ]);

        $this->assertDatabaseHas('permissions', [
            'id' => $permission->id,
            'name' => 'update-users',
            'guard_name' => 'api',
        ]);
    }

    public function test_update_permission_partial_mutation(): void
    {
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!, $name: String) {
                updatePermission(id: $id, name: $name) {
                    id
                    name
                    guard_name
                }
            }
        ', [
            'id' => (string) $permission->id,
            'name' => 'update-users',
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('updatePermission', [
            'id' => (string) $permission->id,
            'name' => 'update-users',
            'guard_name' => 'web', // Should remain unchanged
        ]);
    }

    public function test_delete_permission_mutation(): void
    {
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!) {
                deletePermission(id: $id)
            }
        ', [
            'id' => (string) $permission->id,
        ]);

        $response->assertGraphQLResponseHasNoErrors();
        $response->assertGraphQLFragment('deletePermission', true);

        $this->assertDatabaseMissing('permissions', [
            'id' => $permission->id,
        ]);
    }

    public function test_create_permission_validation(): void
    {
        // Test unique name validation
        Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($name: String!, $guardName: String!) {
                createPermission(name: $name, guard_name: $guardName) {
                    id
                    name
                }
            }
        ', [
            'name' => 'edit-users', // Duplicate name
            'guardName' => 'web',
        ]);

        $response->assertGraphQLErrorMessage('The name has already been taken.');
    }

    public function test_update_permission_validation(): void
    {
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!, $name: String) {
                updatePermission(id: $id, name: $name) {
                    id
                    name
                }
            }
        ', [
            'id' => '999', // Non-existent ID
            'name' => 'update-users',
        ]);

        $response->assertGraphQLErrorMessage('The selected id is invalid.');
    }

    public function test_delete_permission_validation(): void
    {
        $response = $this->graphQL(/** @lang GraphQL */ '
            mutation($id: ID!) {
                deletePermission(id: $id)
            }
        ', [
            'id' => '999', // Non-existent ID
        ]);

        $response->assertGraphQLErrorMessage('The selected id is invalid.');
    }
}
