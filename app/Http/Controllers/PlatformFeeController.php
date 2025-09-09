<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Models\PlatformFee;
use Exception;
use Illuminate\Http\Request;

class PlatformFeeController extends Controller
{


    use ApiResponse;



    /**
     * Display the specified resource.
     */
    public function show()
    {
        try {
            $fee = PlatformFee::findOrFail(1);

            $response = [
                'contact_fee' => $fee->contact_fee,

                'platform_fee' => $fee->platform_fee,
                'platform_fee_type' => $fee->platform_fee_type,
                'formatted_platform_fee' => $fee->platform_fee_type === 'percentage'
                    ? $fee->platform_fee . '%'
                    : number_format($fee->platform_fee, 2),

                'client_order_fee' => $fee->client_order_fee,
                'client_order_fee_type' => $fee->client_order_fee_type,
                'formatted_client_order_fee' => $fee->client_order_fee_type === 'percentage'
                    ? $fee->client_order_fee . '%'
                    : number_format($fee->client_order_fee, 2),
            ];

            return $this->successResponse($response, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }





    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $data = $request->validate([
                'contact_fee' => 'required|numeric|min:0',

                'platform_fee' => 'required|numeric|min:0',
                'platform_fee_type' => 'required|in:fixed,percentage',

                'client_order_fee' => 'required|numeric|min:0',
                'client_order_fee_type' => 'required|in:fixed,percentage',
            ]);

            // التحقق من النسب المئوية
            if ($data['platform_fee_type'] === 'percentage' && $data['platform_fee'] > 100) {
                return $this->errorResponse('Platform fee percentage cannot exceed 100%', 422);
            }

            if ($data['client_order_fee_type'] === 'percentage' && $data['client_order_fee'] > 100) {
                return $this->errorResponse('Client order fee percentage cannot exceed 100%', 422);
            }

            $fee = PlatformFee::findOrFail(1);
            $fee->update($data);

            return $this->successResponse($fee, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
