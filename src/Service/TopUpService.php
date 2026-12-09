<?php

// Généré par scripts/generate.py depuis la référence de l'API. Ne pas modifier à la main.

declare(strict_types=1);

namespace MercyPay\Service;

use MercyPay\MercyPayObject;
use MercyPay\Page;

final class TopUpService extends AbstractService
{
    /**
     * Recharger le solde.
     *
     * POST /api/v1/top_ups
     *
     * @param  array{country: string, provider: string, amount: int, return_url?: string}  $params
     * @param  array{idempotency_key?: string}  $options
     */
    public function create(array $params, array $options = []): MercyPayObject
    {
        return $this->object('POST', 'top_ups', $params, $options);
    }

    /**
     * Lister les rechargements.
     *
     * GET /api/v1/top_ups
     *
     * @param  array{limit?: int, starting_after?: string, ending_before?: string, created?: array{gte?: string, lte?: string}}  $params
     */
    public function all(array $params = []): Page
    {
        return $this->list('top_ups', $params);
    }

    /**
     * Lire un rechargement.
     *
     * GET /api/v1/top_ups/{id}
     *
     * @param  array<string, mixed>  $params
     */
    public function retrieve(string $id, array $params = []): MercyPayObject
    {
        return $this->object('GET', 'top_ups/'.self::id($id), $params);
    }
}
