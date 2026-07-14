<?php

namespace App\Http\Controllers\API\V1;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Helpers\ConnectIPSToken;
use App\Jobs\ProcessOrder;
use App\Services\ConnectIPSService;
use App\Models\ConnectIPSTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Validate ConnectIPS transaction and mark order as paid if successful.
     */
    public function validateIpsTransaction(Request $request, ConnectIPSService $service)
    {
        try {
            $validated = $request->validate([
                'referenceId' => 'required|string',
            ]);

            $referenceId = trim($validated['referenceId']);
            $order = Order::where('transaction_id', $referenceId)->first();

            Log::info("Validating ConnectIPS transaction for ReferenceID: {$referenceId}");
            Log::info('Order found:', [$order ? $order->toArray() : null]);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            $amount = $order->total_amount * 100;

            // Generate token
            $token = ConnectIPSToken::generateToken(
                config('connectips.merchant_id'),
                config('connectips.app_id'),
                $referenceId,
                (float)$amount
            );

            Log::info('Generated Token: ' . $token);

            // Validate transaction with ConnectIPS API
            $response = $service->validateTransaction($referenceId, $amount, $token);

            // Store transaction details in DB
            $connectipsTxn = ConnectIPSTransaction::updateOrCreate(
                ['reference_id' => $referenceId],
                [
                    'merchant_id' => config('connectips.merchant_id'),
                    'app_id' => config('connectips.app_id'),
                    'txn_amt' => $amount,
                    'token' => $token,
                    'status' => $response['status'] ?? 'PENDING',
                    'status_desc' => $response['statusDesc'] ?? null,
                    'response_payload' => json_encode($response),
                ]
            );

            $landing_data = Helpers::get_landing_data();
            $customer = $order->customer;
            $invoiceEmail = $customer->email ?? $order->customer_email ?? 'no-email@unknown.com';

            // ✅ If payment successful → mark order paid & send confirmation mail
            if (isset($response['status']) && strtoupper($response['status']) === 'SUCCESS') {
                $order->update(['payment_status' => 'paid']);

                ProcessOrder::dispatch(
                    $landing_data,
                    $customer->full_name ?? 'Customer',
                    $invoiceEmail,
                    $order->order_id
                );

                Log::info("✅ Payment SUCCESS for Order: {$order->order_id} | Mail dispatched.");
            } else {
                Log::warning("⚠️ Payment not successful for ReferenceID: {$referenceId}");
            }

            return response()->json([
                'success' => true,
                'transaction' => $connectipsTxn,
                'response' => $response,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error_type' => 'validation',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('❌ Exception in validateIpsTransaction: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error_type' => 'exception',
                'message' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ], 500);
        }
    }

    /**
     * Fetch transaction details from ConnectIPS.
     */
    public function transactionDetails(Request $request, ConnectIPSService $service)
    {
        try {
            $validated = $request->validate([
                'referenceId' => 'required|string',
            ]);

            $referenceId = trim($validated['referenceId']);
            $order = Order::where('transaction_id', $referenceId)->first();

            Log::info("Fetching ConnectIPS transaction details for ReferenceID: {$referenceId}");
            Log::info('Order found:', [$order ? $order->toArray() : null]);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            $amount = $order->total_amount * 100;

            // Generate token
            $token = ConnectIPSToken::generateToken(
                config('connectips.merchant_id'),
                config('connectips.app_id'),
                $referenceId,
                (float)$amount
            );

            Log::info('Generated Token for Details: ' . $token);

            // Get transaction details from ConnectIPS
            $response = $service->ipsDetails($referenceId, $amount, $token);

            Log::info('ConnectIPS Transaction Details Response:', $response);

            $landing_data = Helpers::get_landing_data();
            $customer = $order->customer;
            $invoiceEmail = $customer->email ?? $order->customer_email ?? 'no-email@unknown.com';

            // ✅ Optional: If payment success, mark paid and send mail again
            if (isset($response['status']) && strtoupper($response['status']) === 'SUCCESS' && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'paid']);

                ProcessOrder::dispatch(
                    $landing_data,
                    $customer->full_name ?? 'Customer',
                    $invoiceEmail,
                    $order->order_id
                );

                Log::info("✅ Payment SUCCESS on details check for Order: {$order->order_id} | Mail dispatched.");
            }

            return response()->json([
                'success' => true,
                'order' => $order,
                'response' => $response,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error_type' => 'validation',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('❌ Exception in transactionDetails: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error_type' => 'exception',
                'message' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ], 500);
        }
    }
}
