<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProposalRequest;
use App\Http\Requests\UpdateProposalRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Proposal;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // التحقق من أن order_id موجود في الطلب
            $request->validate([
                'order_id' => 'required|exists:orders,id',
            ]);

            $proposals = Proposal::with(['user'])
                ->where('order_id', $request->order_id)
                ->latest()
                ->paginate(12);

            return $this->paginationResponse($proposals, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function ProviderProposal(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:orders,id',
            ]);

            $proposals = Proposal::where('user_id', $request->user_id)
                ->with(['order:id,title,description,image,status,category_id', 'order.category:id,title_en,title_ar'])
                ->get();

            return $this->successResponse($proposals, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProposalRequest $request)
    {
        try {
            $data = $request->validated();
            $proposal = Proposal::create($data);

            return $this->successResponse($proposal->load(['user']), 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($proposalId)
    {
        try {
            $proposal = Proposal::with(['user', 'order'])->findOrFail($proposalId);
            return $this->successResponse($proposal, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProposalRequest $request,  $proposalId)
    {
        try {
            $data = $request->validated();
            $proposal = Proposal::with(['user', 'order'])->findOrFail($proposalId);
            $proposal->update($data);
            return $this->successResponse($proposal, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($proposalId)
    {
        try {
            $proposal = Proposal::findOrFail($proposalId);
            $proposal->delete();
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
