<?php

namespace App\Services;

use Exception;

class CoinToss
{
    public function charge(int $amount)
    {
        // Simulate a 50/50 chance of failure
        if (rand(0, 1) === 0) {
            throw new Exception("Connection timed out to Bank API.");
        }

        return "Transaction ID: " . uniqid('TXN_');
    }
}
