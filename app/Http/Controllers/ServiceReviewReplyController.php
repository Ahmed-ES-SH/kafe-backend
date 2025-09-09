<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceReviewReplyRequest;
use App\Http\Traits\ApiResponse;
use App\Models\ServicePurchase;
use App\Models\ServiceReview;
use App\Models\ServiceReviewReply;
use Illuminate\Http\Request;

class ServiceReviewReplyController extends Controller
{
    use ApiResponse;
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceReviewReplyRequest $request)
    {
        try {
            $data = $request->validated();



            // تحقق أن المستخدم الحالي هو مقدم الخدمة الحقيقي
            if ($data['provider_id'] !== (int) $data['provider_id']) {
                return $this->errorResponse('Unauthorized: You are not the provider of this service.', 403);
            }

            // تحقق أن عملية الشراء مرتبطة بالخدمة والبائع
            $purchase = ServicePurchase::where('id', $data['purchase_id'])
                ->where('service_id', $data['service_id'])
                ->where('seller_id', $data['provider_id'])
                ->first();

            if (!$purchase) {
                return $this->errorResponse('Invalid purchase information for this reply.', 403);
            }

            // تحقق أن المراجعة مرتبطة بنفس عملية الشراء
            $review = ServiceReview::where('id', $data['review_id'])
                ->where('purchase_id', $purchase->id)
                ->first();

            if (!$review) {
                return $this->errorResponse('Review not found for the given purchase.', 404);
            }

            // تأكد أنه لم يتم الرد مسبقًا (رد واحد لكل مراجعة)
            $existingReply = ServiceReviewReply::where('review_id', $review->id)->first();
            if ($existingReply) {
                return $this->errorResponse('You have already replied to this review.', 409);
            }

            // إنشاء الرد
            $reply = ServiceReviewReply::create([
                'content'     => $data['content'],
                'service_id'  => $data['service_id'],
                'provider_id' => $data['provider_id'],
                'purchase_id' => $data['purchase_id'],
                'review_id'   => $data['review_id'],
                'recommend_rating'   => $data['recommend_rating'],
                'communication_rating'   => $data['communication_rating'],
            ]);

            return $this->successResponse($reply, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
