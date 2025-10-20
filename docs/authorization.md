# Authorization System Documentation

## Overview

This document describes the comprehensive authorization system implemented in the Fatih Backend application using Laravel Permission (Spatie) package with GraphQL API support. The system provides role-based and permission-based access control with full CRUD operations and GraphQL mutations.

## Table of Contents

- [Features](#features)
- [Architecture](#architecture)
- [Models](#models)
- [GraphQL Schema](#graphql-schema)
- [Mutations](#mutations)
- [Queries](#queries)
- [Authorization Directives](#authorization-directives)
- [API Usage](#api-usage)
- [Testing](#testing)
- [Configuration](#configuration)
- [Troubleshooting](#troubleshooting)

## Features

### Core Features
- **Role-Based Access Control (RBAC)**: Users can be assigned roles
- **Permission-Based Access Control**: Users can have direct permissions
- **Combined Authorization**: Users can have both roles and direct permissions
- **Role-Permission Management**: Roles can have multiple permissions
- **GraphQL API**: Full GraphQL support for all authorization operations
- **Custom Directives**: Built-in authorization directives for GraphQL
- **Guard Support**: Multi-guard support (web, sanctum, etc.)

### CRUD Operations
- **Roles**: Create, Read, Update, Delete roles
- **Permissions**: Create, Read, Update, Delete permissions
- **User Assignments**: Assign/revoke roles and permissions to/from users
- **Role-Permission Management**: Assign/revoke permissions to/from roles

## Architecture

### Package Dependencies
- **Laravel Permission (Spatie)**: Core authorization package
- **Laravel Sanctum**: API authentication
- **Lighthouse GraphQL**: GraphQL API framework
- **Laravel 12**: Framework version

### Database Structure
```
users
├── id
├── name
├── email
├── password
└── timestamps

roles
├── id
├── name
├── guard_name
└── timestamps

permissions
├── id
├── name
├── guard_name
└── timestamps

model_has_roles
├── role_id
├── model_type
├── model_id
└── guard_name

model_has_permissions
├── permission_id
├── model_type
├── model_id
└── guard_name

role_has_permissions
├── permission_id
├── role_id
└── guard_name
```

## Models

### User Model
```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    // ... other model code
}
```

### Role Model
```php
<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    public function users(): \Illuminate\Database\Eloquent\Relations\MorphToMany
    {
        return $this->morphedByMany(
            User::class,
            'model',
            'model_has_roles',
            'role_id',
            'model_id'
        );
    }

    public function permissions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'role_has_permissions',
            'role_id',
            'permission_id'
        );
    }
}
```

### Permission Model
```php
<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    public function users(): \Illuminate\Database\Eloquent\Relations\MorphToMany
    {
        return $this->morphedByMany(
            User::class,
            'model',
            'model_has_permissions',
            'permission_id',
            'model_id'
        );
    }

    public function roles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_has_permissions',
            'permission_id',
            'role_id'
        );
    }
}
```

## GraphQL Schema

### Types

#### Role Type
```graphql
type Role {
    id: ID!
    name: String!
    guard_name: String!
    permissions: [Permission!]!
    users: [User!]!
    users_count: Int!
    created_at: DateTime!
    updated_at: DateTime!
}
```

#### Permission Type
```graphql
type Permission {
    id: ID!
    name: String!
    guard_name: String!
    roles: [Role!]!
    users: [User!]!
    users_count: Int!
    roles_count: Int!
    created_at: DateTime!
    updated_at: DateTime!
}
```

#### User Type Extensions
```graphql
type User {
    # ... existing fields
    "User's roles."
    roles: [Role!]! @field(resolver: "App\\GraphQL\\Resolvers\\User\\UserRolesResolver")

    "User's permissions."
    permissions: [Permission!]! @field(resolver: "App\\GraphQL\\Resolvers\\User\\UserPermissionsResolver")

    "Check if user has a specific role."
    hasRole(role: String!): Boolean! @field(resolver: "App\\GraphQL\\Resolvers\\User\\UserHasRoleResolver")

    "Check if user has a specific permission."
    hasPermission(permission: String!): Boolean! @field(resolver: "App\\GraphQL\\Resolvers\\User\\UserHasPermissionResolver")
}
```

## Mutations

### Role Mutations

#### Create Role
```graphql
createRole(
    name: String! @rules(apply: ["required", "string", "max:255", "unique:roles,name"])
    guard_name: String! @rules(apply: ["required", "string", "max:255"])
    permissions: [String!]
): Role! @field(resolver: "App\\GraphQL\\Mutations\\Role\\CreateRoleMutation") @guard(with: ["sanctum"])
```

#### Update Role
```graphql
updateRole(
    id: ID! @rules(apply: ["required", "exists:roles,id"])
    name: String @rules(apply: ["string", "max:255"])
    guard_name: String @rules(apply: ["string", "max:255"])
): Role! @field(resolver: "App\\GraphQL\\Mutations\\Role\\UpdateRoleMutation") @guard(with: ["sanctum"])
```

#### Delete Role
```graphql
deleteRole(
    id: ID! @rules(apply: ["required", "exists:roles,id"])
): Boolean! @field(resolver: "App\\GraphQL\\Mutations\\Role\\DeleteRoleMutation") @guard(with: ["sanctum"])
```

#### Assign Role to User
```graphql
assignRole(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
    role: String! @rules(apply: ["required", "string", "exists:roles,name"])
): User! @field(resolver: "App\\GraphQL\\Mutations\\Role\\AssignRoleMutation") @guard(with: ["sanctum"])
```

#### Revoke Role from User
```graphql
revokeRole(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
    role: String! @rules(apply: ["required", "string", "exists:roles,name"])
): User! @field(resolver: "App\\GraphQL\\Mutations\\Role\\RevokeRoleMutation") @guard(with: ["sanctum"])
```

#### Sync User Roles
```graphql
syncRoles(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
    roles: [String!]!
): User! @field(resolver: "App\\GraphQL\\Mutations\\Role\\SyncRolesMutation") @guard(with: ["sanctum"])
```

### Permission Mutations

#### Create Permission
```graphql
createPermission(
    name: String! @rules(apply: ["required", "string", "max:255", "unique:permissions,name"])
    guard_name: String! @rules(apply: ["required", "string", "max:255"])
): Permission! @field(resolver: "App\\GraphQL\\Mutations\\Permission\\CreatePermissionMutation") @guard(with: ["sanctum"])
```

#### Update Permission
```graphql
updatePermission(
    id: ID! @rules(apply: ["required", "exists:permissions,id"])
    name: String @rules(apply: ["string", "max:255"])
    guard_name: String @rules(apply: ["string", "max:255"])
): Permission! @field(resolver: "App\\GraphQL\\Mutations\\Permission\\UpdatePermissionMutation") @guard(with: ["sanctum"])
```

#### Delete Permission
```graphql
deletePermission(
    id: ID! @rules(apply: ["required", "exists:permissions,id"])
): Boolean! @field(resolver: "App\\GraphQL\\Mutations\\Permission\\DeletePermissionMutation") @guard(with: ["sanctum"])
```

#### Assign Permission to User
```graphql
assignPermission(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
    permission: String! @rules(apply: ["required", "string", "exists:permissions,name"])
): User! @field(resolver: "App\\GraphQL\\Mutations\\Permission\\AssignPermissionMutation") @guard(with: ["sanctum"])
```

#### Revoke Permission from User
```graphql
revokePermission(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
    permission: String! @rules(apply: ["required", "string", "exists:permissions,name"])
): User! @field(resolver: "App\\GraphQL\\Mutations\\Permission\\RevokePermissionMutation") @guard(with: ["sanctum"])
```

#### Sync User Permissions
```graphql
syncPermissions(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
    permissions: [String!]!
): User! @field(resolver: "App\\GraphQL\\Mutations\\Permission\\SyncPermissionsMutation") @guard(with: ["sanctum"])
```

### Role-Permission Management

#### Give Permission to Role
```graphql
giveRolePermission(
    role: String! @rules(apply: ["required", "string", "exists:roles,name"])
    permission: String! @rules(apply: ["required", "string", "exists:permissions,name"])
): Role! @field(resolver: "App\\GraphQL\\Mutations\\Role\\GiveRolePermissionMutation") @guard(with: ["sanctum"])
```

#### Revoke Permission from Role
```graphql
revokeRolePermission(
    role: String! @rules(apply: ["required", "string", "exists:roles,name"])
    permission: String! @rules(apply: ["required", "string", "exists:permissions,name"])
): Role! @field(resolver: "App\\GraphQL\\Mutations\\Role\\RevokeRolePermissionMutation") @guard(with: ["sanctum"])
```

## Queries

### List All Roles
```graphql
roles: [Role!]! @field(resolver: "App\\GraphQL\\Queries\\Role\\RolesQuery") @guard(with: ["sanctum"])
```

### List All Permissions
```graphql
permissions: [Permission!]! @field(resolver: "App\\GraphQL\\Queries\\Permission\\PermissionsQuery") @guard(with: ["sanctum"])
```

### Get User's Roles
```graphql
userRoles(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
): [Role!]! @field(resolver: "App\\GraphQL\\Queries\\Role\\UserRolesQuery") @guard(with: ["sanctum"])
```

### Get User's Permissions
```graphql
userPermissions(
    user_id: ID! @rules(apply: ["required", "exists:users,id"])
): [Permission!]! @field(resolver: "App\\GraphQL\\Queries\\Permission\\UserPermissionsQuery") @guard(with: ["sanctum"])
```

## Authorization Directives

### @can Directive
```graphql
type Query {
    sensitiveData: String @can(ability: "view-sensitive-data")
}
```

### @role Directive
```graphql
type Query {
    adminOnlyData: String @role(role: "admin")
}
```

### @hasAnyRole Directive
```graphql
type Query {
    managerData: String @hasAnyRole(roles: ["admin", "manager"])
}
```

### @hasAnyPermission Directive
```graphql
type Query {
    userData: String @hasAnyPermission(permissions: ["view-users", "edit-users"])
}
```

## API Usage

### Authentication
All mutations and queries require authentication via Laravel Sanctum:

```http
Authorization: Bearer {token}
```

### Example Requests

#### Create a Role
```json
{
  "query": "mutation { createRole(name: \"admin\", guard_name: \"web\", permissions: [\"edit-users\", \"delete-users\"]) { id name guard_name permissions { name } } }"
}
```

#### Assign Role to User
```json
{
  "query": "mutation { assignRole(user_id: \"1\", role: \"admin\") { id name roles { name } } }"
}
```

#### List All Roles
```json
{
  "query": "query { roles { id name guard_name permissions { name } users { name } } }"
}
```

#### Check User Permissions
```json
{
  "query": "query { user(id: \"1\") { id name permissions { name } hasPermission(permission: \"edit-users\") } }"
}
```

## Testing

### Feature Tests
The system includes comprehensive feature tests covering:
- Role CRUD operations
- Permission CRUD operations
- User role assignments
- User permission assignments
- Role-permission management
- Authorization directives

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/GraphQL/RoleMutationTest.php

# Run with filter
php artisan test --filter=testCreateRole
```

### Test Examples

#### Role Creation Test
```php
public function testCreateRole(): void
{
    $user = User::factory()->create();
    $this->actingAs($user, 'sanctum');

    $response = $this->graphQL(/** @lang GraphQL */ '
        mutation {
            createRole(name: "admin", guard_name: "web") {
                id
                name
                guard_name
            }
        }
    ');

    $response->assertJson([
        'data' => [
            'createRole' => [
                'name' => 'admin',
                'guard_name' => 'web',
            ],
        ],
    ]);
}
```

## Configuration

### Permission Configuration
The system uses custom models configured in `config/permission.php`:

```php
<?php

return [
    'models' => [
        'permission' => App\Models\Permission::class,
        'role' => App\Models\Role::class,
    ],
    // ... other configuration
];
```

### Guard Configuration
All operations use the `web` guard by default, with support for multiple guards:

```php
// In mutation resolvers
$role = Role::findByName($args['role'], 'web');
$permission = Permission::findByName($args['permission'], 'web');
```

## Troubleshooting

### Common Issues

#### Guard Mismatch Error
**Error**: "There is no permission named `edit-users` for guard `sanctum`."

**Solution**: Ensure all operations use the correct guard:
```php
$permission = Permission::findByName($permissionName, 'web');
```

#### Validation Errors for Array Inputs
**Error**: "The permissions.0 field must be an array."

**Solution**: Remove `@rules` directive for array fields and implement manual validation in resolvers.

#### Pagination Errors
**Error**: "Cannot query field 'name' on type 'PermissionPaginator'."

**Solution**: Remove `@paginate` directive and use custom field resolvers.

### Debug Commands

#### Check User Permissions
```php
// In tinker
$user = User::find(1);
$user->getAllPermissions();
$user->getRoles();
```

#### Check Role Permissions
```php
// In tinker
$role = Role::findByName('admin', 'web');
$role->permissions;
```

#### Check Database
```sql
-- Check role assignments
SELECT * FROM model_has_roles;

-- Check permission assignments
SELECT * FROM model_has_permissions;

-- Check role-permission relationships
SELECT * FROM role_has_permissions;
```

## Best Practices

### Security
1. Always validate permissions on the backend
2. Use appropriate guards for different contexts
3. Implement proper error handling
4. Log authorization attempts

### Performance
1. Use eager loading for relationships
2. Cache frequently accessed permissions
3. Use database indexes on frequently queried fields
4. Consider pagination for large datasets

### Code Organization
1. Keep resolvers focused and single-purpose
2. Use consistent naming conventions
3. Implement proper error handling
4. Write comprehensive tests

## Migration Guide

### From Basic Laravel Auth
1. Install Laravel Permission package
2. Run migrations
3. Update User model with HasRoles trait
4. Create custom Role and Permission models
5. Update GraphQL schema
6. Implement resolvers and mutations

### Updating Existing System
1. Backup existing data
2. Run new migrations
3. Update model relationships
4. Test all functionality
5. Update frontend integration

## Support

For issues and questions:
1. Check the troubleshooting section
2. Review test cases for examples
3. Check Laravel Permission documentation
4. Review GraphQL Lighthouse documentation

---

*This documentation is maintained alongside the codebase and should be updated when new features are added or existing functionality is modified.*
