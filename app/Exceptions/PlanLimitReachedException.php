<?php

namespace App\Exceptions;

use Exception;

class PlanLimitReachedException extends Exception
{
    public function __construct(public string $metric, public ?int $limit)
    {
        parent::__construct(sprintf(
            'You have reached the %s limit (%s) of your current plan. Upgrade your plan to continue.',
            $metric,
            $limit ?? 'unlimited'
        ));
    }
}
