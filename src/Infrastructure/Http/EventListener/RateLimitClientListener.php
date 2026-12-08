<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpKernel\Event\RequestEvent;

/**
 * Stores the client that #[ApiRateLimit] counts the requests of. The default key of #[RateLimit] contains the
 * path, so each episode slug would get its own limit.
 */
#[AsEventListener]
final class RateLimitClientListener
{
    public const string ATTRIBUTE = '_rate_limit_client';

    public function __invoke(RequestEvent $event): void
    {
        $client = $event->getRequest()->getClientIp() ?? 'unknown';
        // An IPv6 client commonly gets a whole /64 network, like in Symfony's RateLimitAttributeListener.
        if (false !== filter_var($client, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV6)) {
            $client = IpUtils::anonymize($client, 0, 8);
        }

        $event->getRequest()->attributes->set(self::ATTRIBUTE, $client);
    }
}
