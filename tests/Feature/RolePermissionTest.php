<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_assigned_role(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $user->assignRole($role);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertTrue($user->hasRole($role));
    }

    public function test_user_can_be_assigned_permission(): void
    {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $user->givePermissionTo($permission);

        $this->assertTrue($user->hasPermissionTo('edit-users'));
        $this->assertTrue($user->hasPermissionTo($permission));
    }

    public function test_role_can_be_given_permission(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $role->givePermissionTo($permission);

        $this->assertTrue($role->hasPermissionTo('edit-users'));
        $this->assertTrue($role->hasPermissionTo($permission));
    }

    public function test_user_inherits_permissions_from_role(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $role->givePermissionTo($permission);
        $user->assignRole($role);

        $this->assertTrue($user->hasPermissionTo('edit-users'));
    }

    public function test_user_roles_can_be_synced(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::create(['name' => 'user', 'guard_name' => 'web']);
        $moderatorRole = Role::create(['name' => 'moderator', 'guard_name' => 'web']);

        $user->assignRole($adminRole);
        $user->assignRole($userRole);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertTrue($user->hasRole('user'));

        $user->syncRoles([$moderatorRole]);

        $this->assertFalse($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('user'));
        $this->assertTrue($user->hasRole('moderator'));
    }

    public function test_user_permissions_can_be_synced(): void
    {
        $user = User::factory()->create();
        $editPermission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);
        $deletePermission = Permission::create(['name' => 'delete-users', 'guard_name' => 'web']);
        $createPermission = Permission::create(['name' => 'create-users', 'guard_name' => 'web']);

        $user->givePermissionTo($editPermission);
        $user->givePermissionTo($deletePermission);

        $this->assertTrue($user->hasPermissionTo('edit-users'));
        $this->assertTrue($user->hasPermissionTo('delete-users'));

        $user->syncPermissions([$createPermission]);

        $this->assertFalse($user->hasPermissionTo('edit-users'));
        $this->assertFalse($user->hasPermissionTo('delete-users'));
        $this->assertTrue($user->hasPermissionTo('create-users'));
    }

    public function test_role_can_be_revoked_from_user(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $user->assignRole($role);
        $this->assertTrue($user->hasRole('admin'));

        $user->removeRole($role);
        $this->assertFalse($user->hasRole('admin'));
    }

    public function test_permission_can_be_revoked_from_user(): void
    {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $user->givePermissionTo($permission);
        $this->assertTrue($user->hasPermissionTo('edit-users'));

        $user->revokePermissionTo($permission);
        $this->assertFalse($user->hasPermissionTo('edit-users'));
    }

    public function test_permission_can_be_revoked_from_role(): void
    {
        $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'edit-users', 'guard_name' => 'web']);

        $role->givePermissionTo($permission);
        $this->assertTrue($role->hasPermissionTo('edit-users'));

        $role->revokePermissionTo($permission);
        $this->assertFalse($role->hasPermissionTo('edit-users'));
    }
}
