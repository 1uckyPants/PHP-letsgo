<?php

declare(strict_types=1);

namespace App\Service;

class PaddlePayment implements PaymentGatewayServiceInterface
{

    public function charge(array $customer, float $amount, float $tax): bool
    {
        echo 'Charging From Paddle <br />';

        return true;
    }
}