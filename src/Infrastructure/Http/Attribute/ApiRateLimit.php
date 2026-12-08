<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Attribute;

use App\Infrastructure\Http\EventListener\RateLimitClientListener;
use Attribute;
use Symfony\Component\HttpKernel\Attribute\RateLimit;

/**
 * All the API routes share the "api" limiter, configured in config/packages/rate_limiter.yaml.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class ApiRateLimit extends RateLimit
{
    public function __construct()
    {
        parent::__construct('api', key: '{' . RateLimitClientListener::ATTRIBUTE . '}', exposeHeaders: true);
    }
}
