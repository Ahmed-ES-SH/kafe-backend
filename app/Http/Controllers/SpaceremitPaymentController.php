<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

class SpaceremitPaymentController extends Controller
{
    public function initiateSpaceremitPayment(Request $request)
    {
        try {
            // 1️⃣ إعدادات البيئة
            $secretKey = env('SPACEREMIT_TEST_SECRET_KEY'); // استخدم Test Secret Key
            $apiUrl = 'https://spaceremit.com/api/v2/payment_info/'; // نقطة النهاية الرسمية

            // 2️⃣ إرسال الطلب لإنشاء عملية الدفع
            $client = new Client();
            $response = $client->post('https://spaceremit.com/api/v2/generate_payment/', [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'amount' => $request->input('amount'),
                    'currency' => 'USD',
                    'fullname' => $request->input('fullname'),
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone'),
                    'notes' => $request->input('notes', ''),
                    'callback_url' => route('spaceremit.callback'), // رابط استقبال الكالباك
                ],
            ]);

            $paymentData = json_decode($response->getBody()->getContents(), true);

            // 3️⃣ إعادة التوجيه لصفحة الدفع أو إرجاع البيانات
            if (isset($paymentData['payment_url'])) {
                return redirect()->away($paymentData['payment_url']);
            }

            return response()->json([
                'message' => 'Payment created, but no payment URL found',
                'data' => $paymentData,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Spaceremit payment error: ' . $e->getMessage(), [
                'request' => $request->all(),
            ]);

            return response()->json([
                'error' => 'Failed to initiate payment',
                'details' => $e->getMessage(),
            ], 500);
        }
    }


    public function webhook(Request $request)
    {
        $payload = $request->json()->all();

        return response()->json(['message' => 'Webhook received']);
    }
}
