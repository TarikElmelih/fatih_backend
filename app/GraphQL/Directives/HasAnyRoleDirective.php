<?php

namespace App\GraphQL\Directives;

use Closure;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Exceptions\AuthorizationException;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Support\Contracts\FieldResolver;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class HasAnyRoleDirective extends BaseDirective implements FieldResolver
{
    /**
     * Name of the directive as used in the schema.
     */
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
"""
Check if the user has any of the specified roles.
"""
directive @hasAnyRole(
    """
    The roles to check for.
    """
    roles: [String!]!
) on FIELD_DEFINITION
GRAPHQL;
    }

    /**
     * Resolve the field directive.
     */
    public function resolveField(Closure $next, $rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->user();

        if (! $user) {
            throw new AuthorizationException('Authentication required.');
        }

        $roles = $this->directiveArgValue('roles');

        if (! $user->hasAnyRole($roles)) {
            throw new AuthorizationException('User does not have any of the required roles: '.implode(', ', $roles));
        }

        return $next($rootValue, $args, $context, $resolveInfo);
    }
}
