<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{

    use ApiResponse;

    public function getUserTransactions(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);

            $transactions = Transaction::where('user_id', $request->user_id)
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return $this->paginationResponse($transactions);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
