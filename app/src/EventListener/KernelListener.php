<?php

namespace App\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class KernelListener
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function onKernelRequest(RequestEvent $event): void
    {

    }
}
