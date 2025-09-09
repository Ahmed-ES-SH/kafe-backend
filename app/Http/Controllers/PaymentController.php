<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCurrentRequest;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Services\NotificationService;
use App\Http\Services\PaymentService;
use App\Mail\NewOrderMail;
use App\Models\CurrentRequest;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\PendingPayments;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserServiceVisibility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;


class PaymentController extends Controller
{
    protected $myFatoorah;
    protected $notificationService;


    public function __construct(PaymentService $myFatoorah, NotificationService $notificationService)
    {
        $this->myFatoorah = $myFatoorah;
        $this->notificationService = $notificationService;
    }

    // ✅ إنشاء طلب دفع
    public function pay(Request $request)
    {

        $temporary_payment_id = uniqid('pay_');

        $data = [
            "PaymentMethodId" => $request->payment_method_id ?? 2,
            "CustomerName"    => $request->customer_name,
            "DisplayCurrencyIso" => "KWD",
            "MobileCountryCode"  => $request->phone_code,
            "CustomerMobile"  => $request->mobile,
            "CustomerEmail"   => $request->email,
            "InvoiceValue"    => $request->amount,
            "TemporaryPaymentId" => $temporary_payment_id,
            "CallBackUrl"     => route('payment.callback', ['temporary_payment_id' => $temporary_payment_id]),
        ];


        PendingPayments::create([
            'temporary_payment_id' => $temporary_payment_id,
            'data' => $request->sending_data
        ]);

        $response = $this->myFatoorah->createPayment($data);

        return response()->json($response);
    }


    public function handleCallback(Request $request)
    {
        try {
            $paymentId = $request->input('paymentId') ?? $request->query('paymentId');
            $temporaryPaymentId = $request->query('temporary_payment_id');
            $temporaryData = PendingPayments::where('temporary_payment_id', $temporaryPaymentId)->first();
            $sedingData = json_decode($temporaryData->data);

            if (!$paymentId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment ID not provided'
                ], 400);
            }


            // Call MyFatoorah service to check payment status
            $status = $this->myFatoorah->getPaymentStatus($paymentId);

            $successUrl = env('SUCCESS_PAYMENT_URL', '/successpayment');
            $failUrl = env('FAILED_PAYMENT_URL', '/failedpayment');

            if (!empty($status['IsSuccess']) && $status['IsSuccess'] === true) {

                DB::transaction(function () use ($sedingData, $temporaryData) {
                    // إنشاء CurrentRequest لكل خدمة
                    foreach ($sedingData->all_net_amount as $data) {
                        CurrentRequest::create([
                            'service_id' => $data->service_id,
                            'buyer_id' => $sedingData->buyer_id,
                            'seller_id' => $data->owner_id,
                            'amount' => $data->gross_amount,
                            'commission' => $data->service_fee,
                            'commission_type' => $data->service_fee_type,
                            'net_amount' => $data->net_amount,
                        ]);
                    }

                    // إنشاء Transactions للمشتري
                    foreach ($sedingData->all_net_amount as $transactionData) {
                        Transaction::create([
                            'user_id' => $sedingData->buyer_id,
                            'type' => "purchase",
                            'direction' => 'out',
                            'amount' => $transactionData->gross_amount,
                        ]);
                    }

                    // إنشاء Transactions للبائع
                    foreach ($sedingData->all_net_amount as $transactionData) {
                        Transaction::create([
                            'user_id' => $transactionData->owner_id,
                            'type' => "deposit",
                            'direction' => 'in',
                            'status' => 'pending',
                            'amount' => $transactionData->gross_amount,
                        ]);

                        $seller = User::find($transactionData->owner_id);
                        if ($seller && $seller->email) {
                            Mail::to($seller->email)->send(new NewOrderMail([
                                'seller_id' => $seller->id,
                                'seller_name' => $seller->name,
                                'buyer_id' => $sedingData->buyer_id,
                                'service_id' => $transactionData->service_id ?? null,
                                'amount' => $transactionData->gross_amount,
                            ]));
                        }

                        $notificationData = [
                            'content' => 'تم إستلام طلب خدمه جديد تحقق من الطلبات الوارده لمعرفة تفاصيل الطلب .',
                            'user_id' => $transactionData->owner_id,
                            'sender_id' => $sedingData->buyer_id,
                        ];

                        $this->notificationService->sendNotification($notificationData);
                    }

                    // إنشاء الفاتورة
                    $invoice_number = uniqid('inv_');
                    Invoice::create([
                        'user_id' => $sedingData->buyer_id,
                        'service_id' => json_encode($sedingData->service_id),
                        'type' => 'service',
                        'invoice_number' => $invoice_number,
                        'amount' => $sedingData->amount
                    ]);

                    // حذف السجل المؤقت بعد النجاح
                    $temporaryData->delete();
                });



                return redirect()->to($successUrl . '?status=' . urlencode($status['InvoiceStatus'] ?? 'paid') . '&paymentId=' . $paymentId);
            } else {
                return redirect()->to($failUrl . '?status=' . urlencode($status['InvoiceStatus'] ?? 'failed') . '&paymentId=' . $paymentId);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }









    //  pay for order proposal accepted


    // ✅ إنشاء طلب دفع
    public function payForOrder(Request $request)
    {

        $temporary_payment_id = uniqid('pay_');

        $data = [
            "PaymentMethodId" => $request->payment_method_id ?? 2,
            "CustomerName"    => $request->customer_name,
            "DisplayCurrencyIso" => "KWD",
            "MobileCountryCode"  => $request->phone_code,
            "CustomerMobile"  => $request->mobile,
            "CustomerEmail"   => $request->email,
            "InvoiceValue"    => $request->amount,
            "TemporaryPaymentId" => $temporary_payment_id,
            "CallBackUrl"     => route('payment.callbackForOrder', ['temporary_payment_id' => $temporary_payment_id]),
        ];


        PendingPayments::create([
            'temporary_payment_id' => $temporary_payment_id,
            'data' => $request->sending_data
        ]);

        $response = $this->myFatoorah->createPayment($data);

        return response()->json($response);
    }


    public function handleCallbackForOrder(Request $request)
    {
        try {
            $paymentId = $request->input('paymentId') ?? $request->query('paymentId');
            $temporaryPaymentId = $request->query('temporary_payment_id');
            $temporaryData = PendingPayments::where('temporary_payment_id', $temporaryPaymentId)->first();
            $sendingData = json_decode($temporaryData->data, true); // now it's an array

            $order = Order::findOrFail($sendingData['order_id']);

            if (!$paymentId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment ID not provided'
                ], 400);
            }

            // Call MyFatoorah service to check payment status
            $status = $this->myFatoorah->getPaymentStatus($paymentId);

            $successUrl = env('SUCCESS_PAYMENT_URL', '/successpayment');
            $failUrl = env('FAILED_PAYMENT_URL', '/failedpayment');

            if (!empty($status['IsSuccess']) && $status['IsSuccess'] === true) {

                DB::transaction(function () use ($sendingData, $temporaryData, $order) {

                    // إنشاء CurrentRequest لكل خدمة
                    CurrentRequest::create([
                        'order_id' => $sendingData['order_id'],
                        'buyer_id' => $sendingData['buyer_id'],
                        'seller_id' => $sendingData['seller_id'],
                        'amount' => $sendingData['amount'],
                        'commission' => $sendingData['commission'],
                        'commission_type' => $sendingData['commission_type'],
                        'net_amount' => $sendingData['net_amount'],
                    ]);

                    // إنشاء Transactions للمشتري
                    Transaction::create([
                        'user_id' => $sendingData['buyer_id'],
                        'type' => "purchase",
                        'direction' => 'out',
                        'amount' => $sendingData['amount'],
                    ]);

                    // إنشاء Transactions للبائع
                    Transaction::create([
                        'user_id' => $sendingData['seller_id'],
                        'type' => "deposit",
                        'direction' => 'in',
                        'status' => 'pending',
                        'amount' => $sendingData['net_amount'],
                    ]);

                    $seller = User::find($sendingData['seller_id']);
                    if ($seller && $seller->email) {
                        Mail::to($seller->email)->send(new NewOrderMail([
                            'seller_id'   => $sendingData['seller_id'],
                            'seller_name' => $seller->name,
                            'buyer_id'    => $sendingData['buyer_id'],
                            'service_id'  => $sendingData['order_id'] ?? null,
                            'amount'      => $sendingData['amount'],
                        ]));
                    }

                    $notificationData = [
                        'content'   => "تمت الموافقة على الطلب المقدم على العرض التالي: {$sendingData['order_title']}",
                        'user_id'   => $sendingData['seller_id'],
                        'sender_id' => $sendingData['buyer_id'],
                    ];

                    $this->notificationService->sendNotification($notificationData);

                    // إنشاء الفاتورة
                    $invoice_number = uniqid('inv_');
                    Invoice::create([
                        'user_id'       => $sendingData['buyer_id'],
                        'order_id'      => $sendingData['order_id'],
                        'type'          => 'order',
                        'invoice_number' => $invoice_number,
                        'amount'        => $sendingData['amount']
                    ]);

                    $order->update([
                        'status'      => 'in_progress',
                        'provider_id' => $sendingData['seller_id']
                    ]);

                    // حذف السجل المؤقت بعد النجاح
                    $temporaryData->delete();
                });

                return redirect()->to($successUrl . '?status=' . urlencode($status['InvoiceStatus'] ?? 'paid') . '&paymentId=' . $paymentId);
            } else {
                return redirect()->to($failUrl . '?status=' . urlencode($status['InvoiceStatus'] ?? 'failed') . '&paymentId=' . $paymentId);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }





    public function payForContact(Request $request)
    {

        $temporary_payment_id = uniqid('pay_');

        $data = [
            "PaymentMethodId" => $request->payment_method_id ?? 2,
            "CustomerName"    => $request->customer_name,
            "DisplayCurrencyIso" => "KWD",
            "MobileCountryCode"  => $request->phone_code,
            "CustomerMobile"  => $request->mobile,
            "CustomerEmail"   => $request->email,
            "InvoiceValue"    => $request->amount,
            "TemporaryPaymentId" => $temporary_payment_id,
            "CallBackUrl"     => route('payment.CallbackForContact', ['temporary_payment_id' => $temporary_payment_id]),
        ];


        PendingPayments::create([
            'temporary_payment_id' => $temporary_payment_id,
            'data' => $request->sending_data
        ]);

        $response = $this->myFatoorah->createPayment($data);

        return response()->json($response);
    }



    public function handleCallbackForContact(Request $request)
    {
        try {
            $paymentId = $request->input('paymentId') ?? $request->query('paymentId');
            $temporaryPaymentId = $request->query('temporary_payment_id');
            $temporaryData = PendingPayments::where('temporary_payment_id', $temporaryPaymentId)->first();
            $sendingData = json_decode($temporaryData->data, true); // now it's an array


            if (!$paymentId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment ID not provided'
                ], 400);
            }

            // Call MyFatoorah service to check payment status
            $status = $this->myFatoorah->getPaymentStatus($paymentId);

            $successUrl = env('SUCCESS_PAYMENT_URL');
            $failUrl = env('FAILED_PAYMENT_URL', '/failedpayment');

            if (!empty($status['IsSuccess']) && $status['IsSuccess'] === true) {

                DB::transaction(function () use ($sendingData, $temporaryData) {

                    // إنشاء CurrentRequest لكل خدمة
                    CurrentRequest::create([
                        'service_id' => $sendingData['service_id'],
                        'buyer_id' => $sendingData['buyer_id'],
                        'seller_id' => $sendingData['seller_id'],
                        'amount' => $sendingData['amount'],
                        'commission' => $sendingData['commission'],
                        'commission_type' => $sendingData['commission_type'],
                        'net_amount' => $sendingData['net_amount'],
                    ]);

                    // إنشاء Transactions للمشتري
                    Transaction::create([
                        'user_id' => $sendingData['buyer_id'],
                        'type' => "purchase",
                        'direction' => 'out',
                        'amount' => $sendingData['amount'],
                    ]);


                    // إنشاء الفاتورة
                    $invoice_number = uniqid('inv_');
                    $invoice =  Invoice::create([
                        'user_id'       => $sendingData['buyer_id'],
                        'service_id'      => $sendingData['json_service_id'],
                        'type'          => 'service',
                        'invoice_number' => $invoice_number,
                        'amount'        => $sendingData['amount']
                    ]);

                    UserServiceVisibility::create([
                        'user_id' => $sendingData['buyer_id'],
                        'service_id' => $sendingData['service_id'],
                        'invoice_id' => $invoice->id
                    ]);

                    // حذف السجل المؤقت بعد النجاح
                    $temporaryData->delete();
                });

                return redirect()->to(
                    "https://mada-plus.com/ar/services/{$sendingData['service_title']}?serviceId={$sendingData['service_id']}&userId={$sendingData['buyer_id']}"
                );
            } else {
                return redirect()->to($failUrl . '?status=' . urlencode($status['InvoiceStatus'] ?? 'failed') . '&paymentId=' . $paymentId);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    // ✅ جلب حالة الدفع
    public function status(Request $request)
    {
        $paymentId = $request->paymentId;

        $response = $this->myFatoorah->getPaymentStatus($paymentId);

        return response()->json($response);
    }
}
