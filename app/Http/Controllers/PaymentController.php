<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CoinToss;
use Illuminate\Support\Facades\Log;
use Exception;

class PaymentController extends Controller
{
    public function pay(Request $request)
    {
        // Get input
        $userId = $request->input('user_id');
        $amount = $request->input('amount');

        $coinToss = new CoinToss();

        try {
            // Attempt payment
            $transactionId = $coinToss->charge($amount);

            // Log success
            Log::info('Payment successful', [
                'user_id' => $userId,
                'amount' => $amount,
                'transaction_id' => $transactionId,
            ]);

            return response()->json([
                'message' => 'Payment successful',
                'transaction_id' => $transactionId,
            ], 200);

        } catch (Exception $e) {
            // Log failure
            Log::critical('Payment system crash', [
                'user_id' => $userId,
                'amount' => $amount,
                'error_message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Payment failed, please try again later.'
            ], 503);
        }
    }
}
