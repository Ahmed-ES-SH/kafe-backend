<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderAdditionalDetailesRequest;
use App\Http\Requests\UpdateOrderAdditionalDetailesRequest;
use App\Http\Traits\ApiResponse;
use App\Models\OrderAdditionalsDetaile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderAdditionalsDetaileController extends Controller
{

    use ApiResponse;


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id'
            ]);
            $order_id = $request->order_id;
            $additionalD_detailes = OrderAdditionalsDetaile::where('order_id', $order_id)->get();
            return $this->successResponse($additionalD_detailes, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderAdditionalDetailesRequest $request)
    {
        try {
            $data = $request->validated();

            // Handle file upload if present
            if ($request->hasFile('file_path')) {
                $file = $request->file('file_path');
                $data['file_path'] = $file->store('order_additionals', 'public');
            }

            // Create the additional detail
            $additional = OrderAdditionalsDetaile::create($data);

            return $this->successResponse($additional, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        try {
            $request->validate([
                'additional_id' => 'required|exists:order_additionals_detailes,id'
            ]);


            $id = $request->additional_id;

            $additional = OrderAdditionalsDetaile::findOrFail($id);

            return $this->successResponse($additional, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderAdditionalDetailesRequest $request)
    {
        try {
            $id = $request->additional_id;
            $detail = OrderAdditionalsDetaile::findOrFail($id);
            $data = $request->validated();

            // Handle replacing file
            if ($request->hasFile('file_path')) {
                // Delete old file if exists
                if ($detail->file_path && Storage::disk('public')->exists($detail->file_path)) {
                    Storage::disk('public')->delete($detail->file_path);
                }

                // Store new file
                $data['file_path'] = $request->file('file_path')->store('order_additionals', 'public');
            }

            $detail->update($data);

            return $this->successResponse($detail, 200);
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
                'additional_id' => 'required|exists:order_additionals_detailes,id'
            ]);

            $id = $request->additional_id;

            $additional = OrderAdditionalsDetaile::findOrFail($id);

            // حذف الملف من التخزين إذا كان موجودًا
            if ($additional->file_path && Storage::exists($additional->file_path)) {
                Storage::delete($additional->file_path);
            }

            // حذف السجل من قاعدة البيانات
            $additional->delete();

            return $this->successResponse('Deleted successfully.', 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
