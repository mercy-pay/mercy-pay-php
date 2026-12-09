<?php

// Généré par scripts/generate.py depuis la référence de l'API. Ne pas modifier à la main.

declare(strict_types=1);

namespace MercyPay\Service;

use MercyPay\MercyPayObject;
use MercyPay\Page;

final class PayoutBatchService extends AbstractService
{
    /**
     * Demander des retraits en lot.
     *
     * POST /api/v1/payout_batches
     *
     * @param  array{payouts: list<array<string, mixed>>}  $params
     * @param  array{idempotency_key?: string}  $options
     */
    public function create(array $params, array $options = []): MercyPayObject
    {
        return $this->object('POST', 'payout_batches', $params, $options);
    }

    /**
     * Lire un lot de retraits.
     *
     * GET /api/v1/payout_batches/{id}
     *
     * @param  array<string, mixed>  $params
     */
    public function retrieve(string $id, array $params = []): MercyPayObject
    {
        return $this->object('GET', 'payout_batches/'.self::id($id), $params);
    }
}
