<?php

namespace App\Http\Controllers;

use App\Http\Services\NotificationService;
use App\Http\Traits\ApiResponse;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\WithdrawRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawRequestController extends Controller
{

    use ApiResponse;
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }


    public function index(Request $request)
    {
        try {
            $status = $request->query('status');

            // 1) الاستعلام لعرض طلبات السحب مع علاقة المستخدم والمحفظة
            $query = WithdrawRequest::with(['user', 'user.wallet']);

            if ($status) {
                $query->where('status', $status);
            }

            $withdrawRequests = $query->paginate(20);

            // 2) تجهيز قائمة الطلبات مع بيانات المستخدم + المحفظة فقط (بدون أي مجموعات)
            $items = $withdrawRequests->map(function ($wr) {
                $wallet = $wr->user->wallet ?? null;
                return [
                    'id' => $wr->id,
                    'amount' => (float) $wr->amount,
                    'status' => $wr->status,
                    'bank_number' => $wr->bank_number,
                    'note' => $wr->note,
                    'meta' => $wr->meta,
                    'created_at' => $wr->created_at,
                    'user' => [
                        'id' => $wr->user->id,
                        'name' => $wr->user->name,
                        'email' => $wr->user->email,
                        'account_type' => $wr->user->account_type,
                        'wallet' => [
                            'available_balance' => (float) ($wallet->available_balance ?? 0),
                            'pending_balance' => (float) ($wallet->pending_balance ?? 0),
                        ],
                    ],
                ];
            });

            // 3) الرد النهائي
            $data = [
                'data' => $items,
                'pagination' => [
                    'current_page' => $withdrawRequests->currentPage(),
                    'last_page'    => $withdrawRequests->lastPage(),
                    'per_page'     => $withdrawRequests->perPage(),
                    'total'        => $withdrawRequests->total(),
                ],
            ];

            return response()->json($data, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function search(Request $request)
    {
        try {
            $search = $request->query('query'); // نجيب قيمة query

            if (!$search) {
                return $this->errorResponse('يرجى إدخال كلمة البحث', 422);
            }

            // 1) الاستعلام مع علاقة المستخدم + المحفظة
            $query = WithdrawRequest::with(['user', 'user.wallet'])
                ->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });

            $withdrawRequests = $query->paginate(20);

            // 2) تجهيز النتائج
            $items = $withdrawRequests->map(function ($wr) {
                $wallet = $wr->user->wallet ?? null;
                return [
                    'id' => $wr->id,
                    'amount' => (float) $wr->amount,
                    'status' => $wr->status,
                    'bank_number' => $wr->bank_number,
                    'note' => $wr->note,
                    'meta' => $wr->meta,
                    'created_at' => $wr->created_at,
                    'user' => [
                        'id' => $wr->user->id,
                        'name' => $wr->user->name,
                        'email' => $wr->user->email,
                        'account_type' => $wr->user->account_type,
                        'wallet' => [
                            'available_balance' => (float) ($wallet->available_balance ?? 0),
                            'pending_balance'   => (float) ($wallet->pending_balance ?? 0),
                        ],
                    ],
                ];
            });

            // 3) الرد النهائي
            $data = [
                'data' => $items,
                'pagination' => [
                    'current_page' => $withdrawRequests->currentPage(),
                    'last_page'    => $withdrawRequests->lastPage(),
                    'per_page'     => $withdrawRequests->perPage(),
                    'total'        => $withdrawRequests->total(),
                ],
            ];

            return $this->successResponse($data, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function show($id)
    {
        $withdrawRequest = WithdrawRequest::with('user:id,name,image,email,account_type,role', 'user.wallet')->findOrFail($id);

        return response()->json($withdrawRequest);
    }



    public function update($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'sender_id' => 'required|exists:users,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $withdraw = WithdrawRequest::findOrFail($id);

        // Choose notification message based on status
        $message = '';
        switch ($request->status) {
            case 'approved':
                $message = "تمت الموافقة على طلب السحب الخاص بك بمبلغ {$withdraw->amount}.";
                break;

            case 'rejected':
                $message = "تم رفض طلب السحب الخاص بك بمبلغ {$withdraw->amount}.";
                break;

            case 'pending':
                $message = "طلب السحب الخاص بك بمبلغ {$withdraw->amount} قيد المراجعة حالياً.";
                break;
        }

        $notificationdata = [
            'content' => $message,
            'user_id' => $request->user_id,
            'sender_id' => $request->sender_id,
        ];

        $this->notificationService->sendNotification($notificationdata);

        DB::transaction(function () use ($withdraw, $request) {
            $withdraw->update(['status' => $request->status]);

            $transaction = Transaction::where('source_type', 'withdraw_requests')
                ->where('source_id', $withdraw->id)
                ->first();

            if ($transaction) {
                switch ($request->status) {
                    case 'approved':
                        // Mark transaction as completed
                        $transaction->update(['status' => 'completed']);
                        break;

                    case 'rejected':
                        // Rollback the transaction or mark it as failed
                        $transaction->update(['status' => 'failed']);

                        // Return amount to user's wallet
                        $wallet = $withdraw->user->wallet;
                        if ($wallet) {
                            $wallet->available_balance += $withdraw->amount;
                            $wallet->save();
                        }
                        break;

                    case 'pending':
                        // Transaction stays pending
                        $transaction->update(['status' => 'pending']);
                        break;
                }
            }
        });

        return response()->json([
            'message' => "Withdrawal request status updated to {$request->status} successfully."
        ]);
    }



    public function destroy($id)
    {
        try {
            $withdraw = WithdrawRequest::findOrFail($id);

            // ✅ لا نحذف المعاملة المرتبطة، فقط نحذف الطلب
            DB::transaction(function () use ($withdraw) {
                $withdraw->delete();
            });

            return response()->json([
                'message' => 'Withdraw request deleted successfully while keeping related transaction.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
