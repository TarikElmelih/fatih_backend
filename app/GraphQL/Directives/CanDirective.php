<?php

namespace App\GraphQL\Directives;

use Closure;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Exceptions\AuthorizationException;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Support\Contracts\FieldResolver;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class CanDirective extends BaseDirective implements FieldResolver
{
    /**
     * Name of the directive as used in the schema.
     */
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
"""
Check if the user has the specified permission(s).
"""
directive @can(
    """
    The permission(s) to check for.
    """
    permission: String!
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

        $permission = $this->directiveArgValue('permission');

        if (! $user->can($permission)) {
            throw new AuthorizationException("User does not have permission: {$permission}");
        }

        return $next($rootValue, $args, $context, $resolveInfo);
    }
}
