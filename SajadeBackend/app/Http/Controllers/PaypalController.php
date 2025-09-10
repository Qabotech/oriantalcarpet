<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Exception;

class PaypalController extends Controller
{
    private function getAccessToken()
    {
        try {
            $clientId = config('services.paypal.client_id');
            $secret = config('services.paypal.secret');
            $url = config('services.paypal.base_url') . '/v1/oauth2/token';

            $response = Http::withBasicAuth($clientId, $secret)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Accept-Language' => 'en_US'
                ])
                ->asForm()
                ->post($url, ['grant_type' => 'client_credentials']);

            if ($response->failed()) {
                Log::error('PayPal Access Token Failure', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'headers' => $response->headers()
                ]);
                return null;
            }

            return $response->json()['access_token'];
        } catch (Exception $e) {
            Log::error('PayPal Access Token Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }
    public function fetchOrders()
    {
        try {
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                throw new Exception('Failed to obtain access token');
            }

            $orders = [];
            $nextPage = config('services.paypal.base_url') . '/v2/checkout/orders?order_by=create_time_desc';

            do {
                $response = Http::withToken($accessToken)
                    ->get($nextPage);

                if ($response->failed()) {
                    Log::error('PayPal Access Token Failure', $response->json() ?? []);
                    break;
                }

                $data = $response->json();
                $orders = array_merge($orders, $data['orders'] ?? []);

                // Handle pagination
                $nextPage = null;
                foreach ($data['links'] ?? [] as $link) {
                    if ($link['rel'] === 'next') {
                        $nextPage = $link['href'];
                        break;
                    }
                }
            } while ($nextPage);

            $this->processOrders($orders);

            return response()->json([
                'message' => 'Orders processed successfully',
                'count' => count($orders)
            ]);

        } catch (Exception $e) {
            Log::error('PayPal Controller Error', ['error' => $e->getMessage()]);
            return response()->json([
                'error' => 'Failed to process orders',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function processOrders(array $orders)
    {
        foreach ($orders as $orderData) {
            try {
                $purchaseUnits = $orderData['purchase_units'][0] ?? [];
                $amount = $purchaseUnits['amount']['value'] ?? null;
                $currency = $purchaseUnits['amount']['currency_code'] ?? null;
                $payer = $orderData['payer'] ?? [];

                if (!$amount || !$currency) {
                    Log::warning('Invalid order data', ['order_id' => $orderData['id'] ?? 'unknown']);
                    continue;
                }

                Order::updateOrCreate(
                    ['order_id' => $orderData['id']],
                    [
                        'status' => $orderData['status'],
                        'amount' => $amount,
                        'currency' => $currency,
                        'payer_email' => $payer['email_address'] ?? null,
                        'payer_name' => $this->formatPayerName($payer),
                        'paypal_data' => json_encode($orderData) // Store raw data for reference
                    ]
                );

            } catch (Exception $e) {
                Log::error('Order Processing Error', [
                    'order_id' => $orderData['id'] ?? 'unknown',
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    private function formatPayerName(array $payer): string
    {
        $nameParts = [];
        if (!empty($payer['name']['given_name'])) {
            $nameParts[] = $payer['name']['given_name'];
        }
        if (!empty($payer['name']['surname'])) {
            $nameParts[] = $payer['name']['surname'];
        }
        return implode(' ', $nameParts) ?: 'Unknown';
    }
}