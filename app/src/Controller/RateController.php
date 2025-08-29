<?php

namespace App\Controller;

use App\DTO\Request\RateQuery;
use App\Repository\RateRepository;
use DateTimeImmutable;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/rates')]
class RateController extends AbstractController
{
    public function __construct(private readonly RateRepository $rateRepository)
    {
    }

    #[Route('/last-24h', name: 'last24h', methods: ['GET'])]
    #[OA\Get(
        path: '/api/rates/last-24h',
        description: 'Returns all collected rates for the specified pair in 5-min intervals...',
        summary: 'Get exchange rates for the last 24 hours',
    )]
    #[OA\Parameter(name: 'pair', in: 'query', required: true, schema: new OA\Schema(type: 'string', example: 'EUR/BTC'))]
    #[OA\Response(
        response: 200,
        description: 'List of rates',
        content: new OA\JsonContent(type: 'array', items: new OA\Items(
            properties: [
                new OA\Property(property: 'pair', type: 'string', example: 'EUR/BTC'),
                new OA\Property(property: 'value', type: 'string', example: '0.00001612'),
                new OA\Property(property: 'collectedAt', type: 'string', format: 'date-time', example: '2025-08-29T06:45:00Z'),
            ]
        ))
    )]
    public function last24h(
        #[MapQueryString] RateQuery $query
    ): JsonResponse {
        $since = new DateTimeImmutable('-24 hours');
        $rates = $this->rateRepository->findByPairSince($query->pair, $since);

        return $this->json($rates);
    }

    #[Route('/day', name: 'day', methods: ['GET'])]
    #[OA\Get(
        path: '/api/rates/day',
        description: 'Returns all collected rates for the given currency pair on the specified day, sampled in 5-minute intervals.',
        summary: 'Get exchange rates for a specific day'
    )]
    #[OA\Parameter(
        name: 'pair',
        description: 'Currency pair in format QUOTE/BASE (e.g. EUR/BTC)',
        in: 'query',
        required: true,
        schema: new OA\Schema(type: 'string', example: 'EUR/BTC')
    )]
    #[OA\Parameter(
        name: 'date',
        description: 'Day to fetch rates for (format: YYYY-MM-DD)',
        in: 'query',
        required: true,
        schema: new OA\Schema(type: 'string', example: '2025-08-29')
    )]
    #[OA\Response(
        response: 200,
        description: 'Array of rate entries with timestamps',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(
                properties: [
                    new OA\Property(property: 'pair', type: 'string', example: 'EUR/BTC'),
                    new OA\Property(property: 'value', type: 'string', example: '0.00001612'),
                    new OA\Property(property: 'collectedAt', type: 'string', format: 'date-time', example: '2025-08-29T06:45:00Z')
                ],
                type: 'object'
            )
        )
    )]
    public function byDay(
        #[MapQueryString] RateQuery $query
    ): JsonResponse {
        if (!$query->date) {
            return $this->json(['error' => 'Date is required.'], 400);
        }

        $day = new DateTimeImmutable($query->date);
        $start = $day->setTime(0, 0, 0);
        $end = $day->setTime(23, 59, 59);
        $rates = $this->rateRepository->findByPairBetween($query->pair, $start, $end);

        return $this->json($rates);
    }
}
