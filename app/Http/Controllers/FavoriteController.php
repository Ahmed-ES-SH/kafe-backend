<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFavoriteRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{

    use ApiResponse;


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);

            $favorites = Favorite::where('user_id', $request->user_id)->with(['order', 'service'])->orderBy('created_at', 'desc')->get();

            return $this->successResponse($favorites, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFavoriteRequest $request)
    {
        try {
            $data = $request->validated();
            $favorite_item = Favorite::create($data);
            $favorite_item->load(['order', 'service']);
            return $this->successResponse($favorite_item, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function checkFavorite(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'order_id'    => 'nullable|exists:orders,id',
                'service_id'  => 'nullable|exists:services,id',
            ]);

            $query = Favorite::where('user_id', $request->user_id);

            if ($request->filled('order_id')) {
                $query->where('order_id', $request->order_id);
            } elseif ($request->filled('service_id')) {
                $query->where('service_id', $request->service_id);
            } else {
                return $this->errorResponse('You must provide either order_id or service_id', 422);
            }

            $exists = $query->exists();

            return $this->successResponse(['is_favorited' => $exists], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        try {
            $request->validate([
                'favorite_id' => 'nullable|exists:favorites,id',
                'order_id' => 'nullable|exists:orders,id',
                'service_id' => 'nullable|exists:services,id',
                'user_id' => 'required|exists:users,id'
            ]);

            $userId = $request->user_id;

            // بحث عن العنصر بناءً على المعرف المتوفر
            $query = Favorite::where('user_id', $userId);

            if ($request->filled('favorite_id')) {
                $query->where('id', $request->favorite_id);
            } elseif ($request->filled('order_id')) {
                $query->where('order_id', $request->order_id);
            } elseif ($request->filled('service_id')) {
                $query->where('service_id', $request->service_id);
            } else {
                return $this->errorResponse('You must provide at least one of: favorite_id, order_id, or service_id', 422);
            }

            $favorite = $query->firstOrFail();
            $favorite->delete();

            return $this->successResponse([], 200, 'The Favorite Item Deleted Successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
