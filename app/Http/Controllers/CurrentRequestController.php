<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Models\CurrentRequest;
use Exception;
use Illuminate\Http\Request;

class CurrentRequestController extends Controller
{

    use ApiResponse;


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = CurrentRequest::query();

            // Filtering by status
            if ($request->has('status') && $request->status !== null) {
                $query->where('status', $request->status);
            }

            // Filtering by buyer_id
            if ($request->has('buyer_id') && $request->buyer_id !== null) {
                $query->where('buyer_id', $request->buyer_id);
            }

            // Filtering by seller_id
            if ($request->has('seller_id') && $request->seller_id !== null) {
                $query->where('seller_id', $request->seller_id);
            }

            // Filtering by service_id
            if ($request->has('service_id') && $request->service_id !== null) {
                $query->where('service_id', $request->service_id);
            }

            // Optional: search by keyword (example: search in amount)
            if ($request->has('search') && $request->search !== null) {
                $keyword = $request->search;
                $query->where(function ($q) use ($keyword) {
                    $q->where('amount', 'like', "%{$keyword}%")
                        ->orWhere('net_amount', 'like', "%{$keyword}%");
                });
            }

            // Pagination (default 15 per page, can change with ?per_page=20)
            $perPage = $request->get('per_page', 15);

            $currentRequests = $query->with(['buyer', 'seller', 'service'])->paginate($perPage);

            return $this->paginationResponse($currentRequests, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getCurrentRequests($id)
    {
        try {
            // الطلبات التي أرسلها المستخدم (هو المشتري)
            $sentRequests = CurrentRequest::with('service:id,title,image,description', 'order:id,title,image')
                ->where('buyer_id', $id)
                ->get();

            // الطلبات التي يستقبلها المستخدم (هو البائع)
            $receivedRequests = CurrentRequest::with('service', 'order:id,title,image')
                ->where('seller_id', $id)
                ->get();

            $data = [
                'sent_requests' => $sentRequests,
                'received_requests' => $receivedRequests,
            ];

            return $this->successResponse($data, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        try {
            $currentRequest = CurrentRequest::with('service', 'buyer', 'seller')->findOrFail($id);
            return $this->successResponse($currentRequest, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
