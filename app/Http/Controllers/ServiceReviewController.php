<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceReviewRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Service;
use App\Models\ServicePurchase;
use App\Models\ServiceReview;
use Illuminate\Http\Request;

class ServiceReviewController extends Controller
{
    use ApiResponse;



    public function getProviderReviews(Request $request)
    {
        try {
            $request->validate([
                'provider_id' => 'required|exists:users,id'
            ]);

            // Get reviews with relationships
            $reviews = ServiceReview::where('provider_id', $request->provider_id)
                ->Orwhere('user_id', $request->provider_id)
                ->with([
                    'reviewer:id,name,image,account_type',
                    'provider:id,name,image,account_type,rating',
                    'reply:id,review_id,content,created_at,recommend_rating,communication_rating',
                    'service:id,title',
                    'order:id,title',
                    'purchase'
                ])
                ->get();

            // Calculate average rating
            $averageRating = ServiceReview::where('provider_id', $request->provider_id)
                ->avg('rating');

            return $this->successResponse([
                'average_rating' => round($averageRating, 1), // optional rounding
                'reviews' => $reviews
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function getServiceReviews(Request $request)
    {
        try {
            $validated = $request->validate([
                'service_id' => 'required|exists:services,id',
            ]);

            $serviceId = $validated['service_id'];

            // Fetch reviews with relations
            $reviewsQuery = ServiceReview::with([
                'reviewer:id,name,image,account_type',
                'provider:id,name,image,account_type,rating',
                'reply:id,review_id,content,created_at,recommend_rating,communication_rating',
            ])->where('service_id', $serviceId);

            $reviews = $reviewsQuery->get();
            $totalReviews = $reviews->count();

            // Calculate averages
            $averages = $reviewsQuery->selectRaw('
            AVG(recommend_rating) as avg_recommend_rating,
            AVG(service_quality_rating) as avg_service_quality_rating,
            AVG(communication_rating) as avg_communication_rating
        ')->first();

            // Star distribution (1-5)
            $starDistribution = [];
            for ($i = 5; $i >= 1; $i--) {
                $count = $reviews->where('rating', $i)->count();
                $percentage = $totalReviews ? round(($count / $totalReviews) * 100, 1) : 0;

                $starDistribution[] = [
                    'star' => $i,
                    'count' => $count,
                    'percentage' => $percentage,
                ];
            }

            $overall_rating = round((
                $averages->avg_recommend_rating +
                $averages->avg_service_quality_rating +
                $averages->avg_communication_rating
            ) / 3, 1);

            Service::where('id', $serviceId)->update(['rating' => $overall_rating]);

            return $this->successResponse([
                'reviews' => $reviews,
                'avg_recommend_rating' => round($averages->avg_recommend_rating, 1),
                'avg_service_quality_rating' => round($averages->avg_service_quality_rating, 1),
                'avg_communication_rating' => round($averages->avg_communication_rating, 1),
                'stars_distribution' => $starDistribution,
                'overall_rating' => $overall_rating,
                'total_reviews' => $totalReviews,
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceReviewRequest $request)
    {
        try {
            $data = $request->validated();

            // التأكد أن المستخدم قام بشراء الخدمة فعليًا
            $purchase = ServicePurchase::where('buyer_id', $data['user_id'])
                ->where('service_id', $data['service_id'])
                ->where('id', $data['purchase_id']) // التأكد أن المراجعة تخص هذه العملية
                ->where('status', 'delivered') // حالة العملية مكتملة
                ->first();

            if (!$purchase) {
                return $this->errorResponse('You cannot review a service you did not purchase or that is not delivered.', 403);
            }

            // التأكد أنه لم يقم بتقييم هذه الخدمة من خلال نفس العملية
            $existingReview = ServiceReview::where('purchase_id', $data['purchase_id'])->first();

            if ($existingReview) {
                return $this->errorResponse('You have already reviewed this purchase.', 409);
            }

            $review = ServiceReview::create([
                'content'     => $data['content'],
                'rating'      => $data['rating'],
                'interaction' => $data['interaction'],
                'service_id'  => $data['service_id'],
                'user_id'     => $data['user_id'],
                'purchase_id' => $data['purchase_id'],
            ]);

            return $this->successResponse($review, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
