<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    protected $client;
    protected $baseUrl;
    protected $clientId;
    protected $secret;

    public function __construct()
    {
        $this->clientId = config('services.paypal.client_id');
        $this->secret = config('services.paypal.secret');
        $this->baseUrl = config('services.paypal.base_url');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
        ]);
    }

    /**
     * Get an access token from PayPal.
     */
    public function getAccessToken()
    {
        try {
            $response = $this->client->post('/v1/oauth2/token', [
                'auth' => [$this->clientId, $this->secret],
                'form_params' => [
                    'grant_type' => 'client_credentials',
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            Log::info('PayPal Access Token:', $data); // Log the token
            return $data['access_token'];
        } catch (\Exception $e) {
            Log::error('Failed to get PayPal access token: ' . $e->getMessage());
            throw $e;
        }
    }
    /**
     * Fetch all orders from PayPal.
     */
    public function getOrders($pageSize = 10, $page = 1)
    {
        try {
            $accessToken = $this->getAccessToken();

            $response = $this->client->get('/v2/checkout/orders', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'query' => [
                    'page_size' => $pageSize,
                    'page' => $page,
                ],
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            Log::error('Failed to fetch PayPal orders: ' . $e->getMessage());
            throw $e;
        }
    }

}