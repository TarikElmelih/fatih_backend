# Authentication Documentation

## Overview

This Laravel application uses **Laravel Sanctum** for API authentication with **GraphQL** as the API layer. The authentication system supports both session-based authentication (for web) and token-based authentication (for API/GraphQL).

## Authentication Architecture

### Guards Configuration

The application is configured with two authentication guards:

1. **Web Guard** (`web`)
   - Driver: `session`
   - Provider: `users`
   - Used for traditional web authentication

2. **Sanctum Guard** (`sanctum`)
   - Driver: `sanctum`
   - Provider: `users`
   - Used for API/GraphQL authentication

### User Model

The `User` model (`App\Models\User`) includes:
- **Laravel Sanctum**: `HasApiTokens` trait for token management
- **Spatie Permissions**: `HasRoles` trait for role-based access control
- **Laravel Notifications**: `Notifiable` trait for notifications

## GraphQL Authentication API

### Available Mutations

#### 1. User Registration
```graphql
mutation Register($name: String!, $email: String!, $password: String!, $password_confirmation: String!) {
  register(
    name: $name
    email: $email
    password: $password
    password_confirmation: $password_confirmation
  ) {
    user {
      id
      name
      email
    }
    access_token
    token_type
  }
}
```

**Validation Rules:**
- `name`: Required, string, max 255 characters
- `email`: Required, valid email, unique in users table
- `password`: Required, string, minimum 8 characters
- `password_confirmation`: Required, must match password

#### 2. User Login
```graphql
mutation Login($email: String!, $password: String!) {
  login(
    email: $email
    password: $password
  ) {
    user {
      id
      name
      email
    }
    access_token
    token_type
  }
}
```

**Validation Rules:**
- `email`: Required, valid email format
- `password`: Required

#### 3. User Logout
```graphql
mutation Logout {
  logout {
    message
  }
}
```

**Requirements:**
- Must be authenticated (requires Sanctum token)
- Deletes all tokens for the authenticated user

#### 4. Token Refresh
```graphql
mutation RefreshToken {
  refreshToken {
    user {
      id
      name
      email
    }
    access_token
    token_type
  }
}
```

**Requirements:**
- Must be authenticated (requires Sanctum token)
- Deletes all existing tokens and creates a new one

### Available Queries

#### 1. Get Current User
```graphql
query Me {
  me {
    id
    name
    email
  }
}
```

**Requirements:**
- Must be authenticated (requires Sanctum token)

#### 2. Find User by ID or Email
```graphql
query FindUser($id: ID) {
  user(id: $id) {
    id
    name
    email
  }
}
```

#### 3. List Users
```graphql
query ListUsers($name: String) {
  users(name: $name) {
    data {
      id
      name
      email
    }
    paginatorInfo {
      currentPage
      lastPage
      total
    }
  }
}
```

## Authentication Flow

### 1. Registration Flow
1. Client sends registration mutation with user details
2. Server validates input data
3. Server creates new user with hashed password
4. Server generates Sanctum token
5. Server returns user data and access token

### 2. Login Flow
1. Client sends login mutation with credentials
2. Server validates email format
3. Server finds user by email
4. Server verifies password using Hash::check()
5. Server generates Sanctum token
6. Server returns user data and access token

### 3. Authenticated Request Flow
1. Client includes `Authorization: Bearer {token}` header
2. Sanctum middleware validates token
3. Server sets authenticated user in request
4. GraphQL resolver can access authenticated user via `Auth::user()`

### 4. Logout Flow
1. Client sends logout mutation with valid token
2. Server identifies authenticated user
3. Server deletes all tokens for the user
4. Server returns success message

## Token Management

### Token Creation
- Tokens are created using `$user->createToken('auth-token')`
- Token name: `auth-token`
- Token type: `Bearer`
- Stored in `personal_access_tokens` table

### Token Validation
- Sanctum middleware validates tokens automatically
- Tokens are checked against the `personal_access_tokens` table
- Invalid or expired tokens result in authentication failure

### Token Expiration
- Token expiration is configured in `config/sanctum.php`
- Default: No expiration (`expiration => null`)
- Can be customized via environment variables

## Security Features

### Password Security
- Passwords are hashed using Laravel's `Hash::make()`
- Password confirmation required during registration
- Minimum password length: 8 characters

### Token Security
- Tokens are stored securely in the database
- Token prefix can be configured via `SANCTUM_TOKEN_PREFIX`
- All user tokens are deleted on logout

### CSRF Protection
- CSRF tokens are validated for stateful domains
- Configured in `config/sanctum.php` middleware

## Configuration

### Environment Variables
```env
# Authentication Guard
AUTH_GUARD=web

# Password Broker
AUTH_PASSWORD_BROKER=users

# User Model
AUTH_MODEL=App\Models\User

# Password Reset Token Table
AUTH_PASSWORD_RESET_TOKEN_TABLE=password_reset_tokens

# Password Timeout (seconds)
AUTH_PASSWORD_TIMEOUT=10800

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1
SANCTUM_TOKEN_PREFIX=
```

### Sanctum Stateful Domains
Configured domains that receive stateful authentication cookies:
- `localhost`
- `localhost:3000`
- `127.0.0.1`
- `127.0.0.1:8000`
- `::1`
- Current application URL with port

## Error Handling

### Authentication Errors
- **Invalid Credentials**: Returns validation error for login
- **Unauthenticated**: Returns 401 for protected endpoints
- **Token Expired**: Returns 401 for expired tokens

### Validation Errors
- **Registration**: Field-specific validation errors
- **Login**: Email format and required field validation
- **GraphQL**: Automatic validation using Lighthouse directives

## Usage Examples

### Frontend Integration

#### JavaScript/TypeScript
```javascript
// Login
const loginMutation = `
  mutation Login($email: String!, $password: String!) {
    login(email: $email, password: $password) {
      user { id name email }
      access_token
      token_type
    }
  }
`;

// Authenticated request
const meQuery = `
  query Me {
    me {
      id
      name
      email
    }
  }
`;

// Include token in headers
const headers = {
  'Authorization': `Bearer ${accessToken}`,
  'Content-Type': 'application/json'
};
```

#### React Example
```jsx
// Store token in localStorage
localStorage.setItem('access_token', response.data.login.access_token);

// Use token in requests
const token = localStorage.getItem('access_token');
const response = await fetch('/graphql', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({ query: meQuery })
});
```

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Personal Access Tokens Table
```sql
CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    abilities TEXT,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX tokenable (tokenable_type, tokenable_id)
);
```

## Best Practices

### Security
1. Always use HTTPS in production
2. Implement rate limiting for authentication endpoints
3. Use strong password policies
4. Regularly rotate tokens if needed
5. Monitor for suspicious authentication attempts

### Performance
1. Use database indexes on frequently queried fields
2. Implement token cleanup for expired tokens
3. Consider token caching for high-traffic applications

### Development
1. Use environment-specific configurations
2. Implement proper error handling
3. Write comprehensive tests for authentication flows
4. Document API changes and versioning

## Troubleshooting

### Common Issues

1. **Token Not Working**
   - Check if token is included in Authorization header
   - Verify token format: `Bearer {token}`
   - Ensure token hasn't expired

2. **CORS Issues**
   - Configure CORS properly for your frontend domain
   - Check Sanctum stateful domains configuration

3. **GraphQL Authentication Errors**
   - Ensure `@guard(with: ["sanctum"])` directive is used
   - Verify Sanctum middleware is properly configured

4. **Token Expiration**
   - Check Sanctum configuration for token expiration
   - Implement token refresh mechanism

## Related Files

- `config/auth.php` - Authentication configuration
- `config/sanctum.php` - Sanctum configuration
- `app/Models/User.php` - User model
- `app/GraphQL/Mutations/Auth/` - Authentication mutations
- `app/GraphQL/Queries/User/` - User queries
- `graphql/schema.graphql` - GraphQL schema
- `database/migrations/` - Database migrations
