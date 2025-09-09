<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Models\Service;
use App\Models\UserServiceVisibility;
use Exception;
use Illuminate\Http\Request;

class UserServiceVisibilityController extends Controller
{

    use ApiResponse;

    public function canView(Request $request)
    {

        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'service_id' => 'required|exists:services,id',
            ]);

            $userId = $request->user_id;
            $serviceId = $request->service_id;

            $service = Service::findOrFail($serviceId);

            // لو الخدمة رقمية → مسموح على طول
            if (!$service->is_physical) {
                return $this->successResponse(['allowed' => true], 200);
            }

            // لو فيزيائية → لازم فاتورة
            $visibility = UserServiceVisibility::where('user_id', $userId)
                ->where('service_id', $service->id)
                ->whereNotNull('invoice_id')
                ->exists();

            return $this->successResponse(['allowed' => $visibility], 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
