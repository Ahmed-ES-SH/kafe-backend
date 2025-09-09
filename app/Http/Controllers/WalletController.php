<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WithdrawRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{

    use ApiResponse;


    public function index(Request $request)
    {
        try {
            $query = Wallet::with('user:id,name,image,account_type,role,gender'); // جلب المستخدم المرتبط بالمحفظة

            // ✅ البحث باسم المستخدم
            if ($request->has('name') && !empty($request->name)) {
                $name = $request->name;
                $query->whereHas('user', function ($q) use ($name) {
                    $q->where('name', 'LIKE', "%{$name}%");
                });
            }

            // ✅ فلترة حسب الحالة (مثال: account_type = provider / client)
            if ($request->has('account_type') && !empty($request->account_type)) {
                $accountType = $request->account_type;
                $query->whereHas('user', function ($q) use ($accountType) {
                    $q->where('account_type', $accountType);
                });
            }

            // ✅ تنفيذ الاستعلام مع pagination
            $wallets = $query->paginate(20);

            // ✅ حساب المجموع الكلي لجميع المستخدمين
            $totals = Wallet::selectRaw('
            SUM(available_balance) as total_available,
            SUM(pending_balance) as total_pending
        ')->first();

            return response()->json([
                'data' => $wallets->items(), // فقط البيانات بدون pagination
                'pagination' => [
                    'current_page' => $wallets->currentPage(),
                    'last_page'    => $wallets->lastPage(),
                    'per_page'     => $wallets->perPage(),
                    'total'        => $wallets->total(),
                    'next_page_url' => $wallets->nextPageUrl(),
                    'prev_page_url' => $wallets->previousPageUrl(),
                ],
                'totals' => $totals,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function search(Request $request)
    {
        try {
            $searchTerm = $request->input('query');

            if (!$searchTerm) {
                return response()->json([
                    'message' => 'يرجى إدخال كلمة البحث.',
                ], 422);
            }

            // ✅ استعلام المحفظة مع المستخدم
            $wallets = Wallet::with('user:id,name,image,account_type,role,gender')
                ->whereHas('user', function ($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%");
                })
                ->paginate(20);

            // ✅ حساب المجموع الكلي لجميع المستخدمين
            $totals = Wallet::selectRaw('
            SUM(available_balance) as total_available,
            SUM(pending_balance) as total_pending
        ')->first();

            return response()->json([
                'data' => $wallets->items(),
                'pagination' => [
                    'current_page' => $wallets->currentPage(),
                    'last_page'    => $wallets->lastPage(),
                    'per_page'     => $wallets->perPage(),
                    'total'        => $wallets->total(),
                    'next_page_url' => $wallets->nextPageUrl(),
                    'prev_page_url' => $wallets->previousPageUrl(),
                ],
                'totals' => $totals,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function totals()
    {
        try {
            $totals = Wallet::selectRaw('
            SUM(available_balance) as total_available,
            SUM(pending_balance) as total_pending
        ')->first();

            return response()->json([
                'data' => $totals,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    // ✅ Show wallet info for a given user
    public function show(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);

            $wallet = Wallet::where('user_id', $request->user_id)->first();

            if (!$wallet) {
                $wallet = Wallet::create([
                    'user_id' => $request->user_id,
                    'available_balance' => 0,
                    'pending_balance' => 0,
                ]);
            }

            $wallet['total_balance'] = $wallet->available_balance + $wallet->pending_balance;

            return $this->successResponse($wallet, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    // ✅ Deposit (simulated) to available balance for given user
    public function deposit(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = User::findOrFail($request->user_id);
        $wallet = $user->wallet ?? $user->wallet()->create([
            'available_balance' => 0,
            'pending_balance' => 0,
        ]);

        DB::transaction(function () use ($wallet, $request, $user) {
            $wallet->increment('available_balance', $request->amount);

            Transaction::create([
                'user_id'    => $user->id,
                'type'       => 'deposit',
                'direction'  => 'in',
                'amount'     => $request->amount,
                'status'     => 'completed',
                'note'       => 'Simulated deposit',
                'meta'       => ['method' => 'manual'],
            ]);
        });

        return response()->json(['message' => 'Deposit successful']);
    }



    // ✅ Add pending balance to a user
    public function addPending(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = User::findOrFail($request->user_id);

        DB::transaction(function () use ($user, $request) {
            $wallet = $user->wallet ?? $user->wallet()->create([
                'available_balance' => 0,
                'pending_balance' => 0,
            ]);

            $wallet->increment('pending_balance', $request->amount);

            Transaction::create([
                'user_id'    => $user->id,
                'type'       => 'sale',
                'direction'  => 'in',
                'amount'     => $request->amount,
                'status'     => 'pending',
                'note'       => 'Service sale - pending earnings',
            ]);
        });

        return response()->json(['message' => 'Pending balance added']);
    }


    // ✅ Release pending balance into available
    public function releasePending(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = User::findOrFail($request->user_id);

        DB::transaction(function () use ($user, $request) {
            $wallet = $user->wallet;

            if (!$wallet || $wallet->pending_balance < $request->amount) {
                throw new \Exception('Not enough pending balance.');
            }

            $wallet->decrement('pending_balance', $request->amount);
            $wallet->increment('available_balance', $request->amount);

            Transaction::create([
                'user_id'    => $user->id,
                'type'       => 'transfer',
                'direction'  => 'in',
                'amount'     => $request->amount,
                'status'     => 'completed',
                'note'       => 'Released from pending to available',
            ]);
        });

        return response()->json(['message' => 'Pending balance released']);
    }



    // ✅ Withdraw from available balance
    public function withdraw(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount'  => 'required|numeric|min:1',
            'bank_number'  => 'required|',
            'method'  => 'required|string', // e.g., bank, paypal, etc.
            'details' => 'nullable|array',
        ]);

        $user = User::findOrFail($request->user_id);
        $wallet = $user->wallet;

        if (!$wallet || $wallet->available_balance < $request->amount) {
            return response()->json(['message' => 'Insufficient balance'], 422);
        }

        DB::transaction(function () use ($wallet, $request, $user) {
            // Deduct from available balance
            $wallet->decrement('available_balance', $request->amount);

            // Create withdraw request first
            $withdrawRequest = WithdrawRequest::create([
                'user_id' => $user->id,
                'amount'  => $request->amount,
                'bank_number' => $request->bank_number,
                'note' => $request->note,
                'status'  => 'pending',
                'meta'    => [
                    'method'  => $request->method,
                    'details' => $request->details ?? [],
                ],
            ]);

            // Then create transaction linked to the withdraw request
            Transaction::create([
                'user_id'     => $user->id,
                'type'        => 'withdrawal',
                'direction'   => 'out',
                'amount'      => $request->amount,
                'status'      => 'pending',
                'note'        => 'Withdrawal request',
                'source_type' => 'withdraw_requests',
                'source_id'   => $withdrawRequest->id,
            ]);
        });

        return response()->json(['message' => 'Withdrawal request submitted successfully.']);
    }
}
