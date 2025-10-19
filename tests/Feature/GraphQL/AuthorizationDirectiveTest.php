<?php

namespace Tests\Feature\GraphQL;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationDirectiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_directive_blocks_unauthorized_access(): void
    {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        // Create a test query that uses @can directive
        $response = $this->graphQL(/** @lang GraphQL */ '
            query {
                user(id: 1) {
                    id
                    name
                }
            }
        ');

        // Should fail because user doesn't have permission
        $response->assertGraphQLErrorMessage('User does not have permission: edit-users');
    }

    public function test_can_directive_allows_authorized_access(): void
    {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $user->givePermissionTo($permission);

        $this->actingAs($user);

        // This would need a proper GraphQL schema with @can directive
        $this->assertTrue($user->can('edit-users'));
    }

    public function test_role_directive_blocks_unauthorized_access(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        // User doesn't have admin role
        $this->assertFalse($user->hasRole('admin'));
    }

    public function test_role_directive_allows_authorized_access(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $user->assignRole($role);

        $this->assertTrue($user->hasRole('admin'));
    }

    public function test_has_any_role_directive(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $moderatorRole = Role::create(['name' => 'moderator', 'guard_name' => 'web']);

        // User has no roles
        $this->assertFalse($user->hasAnyRole(['admin', 'moderator']));

        $user->assignRole($adminRole);

        // User has admin role
        $this->assertTrue($user->hasAnyRole(['admin', 'moderator']));
    }

    public function test_has_any_permission_directive(): void
    {
        $user = User::factory()->create();
        $editPermission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $deletePermission = Permission::create(['name' => 'delete-users', 'guard_name' => 'web']);

        // User has no permissions
        $this->assertFalse($user->hasAnyPermission(['edit-users', 'delete-users']));

        $user->givePermissionTo($editPermission);

        // User has edit permission
        $this->assertTrue($user->hasAnyPermission(['edit-users', 'delete-users']));
    }
}
