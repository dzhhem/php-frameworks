<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LogoutEvent;

/**
 * Without this listener logout tries to redirect, which makes no sense for an API.
 */
#[AsEventListener(event: LogoutEvent::class)]
final class LogoutResponseListener
{
    /**
     * @param LogoutEvent $event
     * @return void
     */
    public function __invoke(LogoutEvent $event): void
    {
        // logout runs before access_control, so a request without a token has to be rejected here
        if ($event->getToken() === null) {
            $event->setResponse(new JsonResponse(['message' => 'JWT Token not found'], Response::HTTP_UNAUTHORIZED));

            return;
        }

        $event->setResponse(new JsonResponse(['message' => 'Logged out'], Response::HTTP_OK));
    }
}
