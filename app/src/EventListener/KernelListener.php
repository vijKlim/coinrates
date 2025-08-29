<?php

namespace App\EventListener;

use App\Logger\RequestLogger;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\Event\TerminateEvent;

class KernelListener
{
    public function __construct(private readonly RequestLogger $logger)
    {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $this->logger->logIncoming($event->getRequest());
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $this->logger->logOutgoing($event->getResponse());
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $ex = $event->getThrowable();

        $response = (new JsonResponse())
            ->setStatusCode(Response::HTTP_OK)
            ->setData(
                [
                    'error'    => 'true',
                    'message'  => $ex->getMessage(),
                    'trace'    => $ex->getTraceAsString(),
                ]
            );

        $event->allowCustomResponseCode();
        $event->setResponse($response);
    }

    public function onKernelTerminate(TerminateEvent $event): void
    {
        $this->logger->save();
    }
}
