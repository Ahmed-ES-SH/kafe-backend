<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class PaymentService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.myfatoorah.api_key'); // ضع الـ apiKey في ملف config/services.php
        $this->baseUrl = config('services.myfatoorah.base_url', 'https://apitest.myfatoorah.com');
    }

    /**
     * Create Payment
     */
    public function createPayment(array $data)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type'  => 'application/json',
            ])->post("{$this->baseUrl}/v2/ExecutePayment", $data);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Payment request failed: ' . $response->body());
        } catch (Exception $e) {
            return [
                'IsSuccess' => false,
                'Message'   => $e->getMessage(),
            ];
        }
    }

    // ✅ دالة جلب حالة الدفع
    public function getPaymentStatus($paymentId)
    {
        $url = $this->baseUrl . '/v2/GetPaymentStatus';

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type'  => 'application/json',
        ])->post($url, [
            'Key' => $paymentId,
            'KeyType' => 'PaymentId'
        ]);

        return $response->json();
    }

    /**
     * Process Payment Only (return success/failure)
     */
    public function processPayment(array $data): bool
    {
        $result = $this->createPayment($data);

        return isset($result['IsSuccess']) && $result['IsSuccess'] === true;
    }
}
