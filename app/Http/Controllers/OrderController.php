<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\Order;
use App\Models\OrderKeyword;
use App\Models\OrderTechnology;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Helpers\TextNormalizer;


class OrderController extends Controller
{

    use ApiResponse;

    protected $imageservice;

    public function __construct(ImageService $imageService)
    {
        $this->imageservice = $imageService;
    }



    public function index(Request $request)
    {
        try {
            $query = Order::select([
                'id',
                'title',
                'description',
                'status',
                'min_budget',
                'max_budget',
                'category_id',
                'user_id',
                'deadline',
                'image',
                'location',
                'created_at',
                'is_physical',
            ]);

            // ✅ البحث باستخدام fulltext و LIKE بعد تنظيف النص
            if ($request->filled('query')) {
                $searchTerm = TextNormalizer::normalizeArabic($request->get('query'));

                $query->where(function ($q) use ($searchTerm) {
                    $q->whereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(title, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و')) LIKE ?", ["%$searchTerm%"])
                        ->orWhereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(description, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و')) LIKE ?", ["%$searchTerm%"]);
                });
            }

            // ✅ فلترة إضافية (كما في السابق)
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('category_id')) {
                $categoryIds = explode(',', $request->get('category_id'));
                $query->whereIn('category_id', $categoryIds);
            }

            $minPrice = $request->get('min_price');
            $maxPrice = $request->get('max_price');

            if (!is_null($minPrice) && !is_null($maxPrice)) {
                $query->where('min_budget', '>=', $minPrice)
                    ->where('max_budget', '<=', $maxPrice);
            } elseif (!is_null($minPrice)) {
                $query->where('min_budget', '>=', $minPrice);
            } elseif (!is_null($maxPrice)) {
                $query->where('max_budget', '<=', $maxPrice);
            }

            $query->orderBy('created_at', 'desc');

            $limit = (int) $request->get('limit', 20);
            $results = $query->paginate($limit);

            $results->loadCount('proposals');
            $results->load([
                'category:id,title_en,title_ar,image',
                'user:id,name,image',
            ]);

            return $this->paginationResponse($results, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function accountOrders(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);

            // Get user's orders
            $orders = Order::withCount('proposals')
                ->with([
                    'category:id,title_en,title_ar,image',
                    'user:id,name,image,rating,account_type',
                    'keywords',
                    'technologies:id,title'
                ])
                ->where('user_id', $request->user_id)
                ->latest()
                ->get();

            if ($orders->isEmpty()) {
                return $this->errorResponse('No orders found for this user.', 404);
            }

            // ✅ Decode location field if needed
            foreach ($orders as $order) {
                if (isset($order->location) && is_string($order->location)) {
                    $decoded = json_decode($order->location, true);
                    $order->location = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                }
            }

            return $this->successResponse($orders, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }





    public function publicOrders(Request $request)
    {
        try {
            // ✅ بدء الاستعلام من قاعدة البيانات
            $query = Order::select([
                'id',
                'title',
                'description',
                'status',
                'min_budget',
                'max_budget',
                'category_id',
                'user_id',
                'deadline',
                'image',
                'location',
                'created_at',
                'is_physical',
            ])
                ->whereNotIn('status', ['completed', 'cancelled', 'in_progress']);

            // ✅ البحث عن الكلمات المفتاحية في العنوان أو الوصف
            // ✅ البحث باستخدام fulltext و LIKE بعد تنظيف النص
            if ($request->filled('query')) {
                $searchTerm = TextNormalizer::normalizeArabic($request->get('query'));

                $query->where(function ($q) use ($searchTerm) {
                    $q->whereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(title, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و')) LIKE ?", ["%$searchTerm%"])
                        ->orWhereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(description, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و')) LIKE ?", ["%$searchTerm%"]);
                });
            }


            // ✅ تصفية حسب الحالة إن كانت صالحة
            if (
                $request->filled('status') &&
                !in_array($request->status, ['completed', 'cancelled', 'in_progress'])
            ) {
                $query->where('status', $request->status);
            }

            // ✅ تصفية حسب التصنيفات
            if ($request->filled('category_id')) {
                $categoryIds = explode(',', $request->get('category_id'));
                $query->whereIn('category_id', $categoryIds);
            }

            // ✅ تصفية حسب المدى السعري
            $minPrice = $request->get('min_price');
            $maxPrice = $request->get('max_price');

            if (!is_null($minPrice) && !is_null($maxPrice)) {
                $query->where('min_budget', '>=', $minPrice)
                    ->where('max_budget', '<=', $maxPrice);
            } elseif (!is_null($minPrice)) {
                $query->where('min_budget', '>=', $minPrice);
            } elseif (!is_null($maxPrice)) {
                $query->where('max_budget', '<=', $maxPrice);
            }

            // ✅ ترتيب حسب الأحدث
            $query->orderBy('created_at', 'desc');

            // ✅ تنفيذ التصفح
            $limit = (int) $request->get('limit', 20);
            $results = $query->paginate($limit);

            // ✅ تحميل العلاقات
            $results->loadCount('proposals');
            $results->loadCount('order_additionals_detaile');
            $results->load([
                'category:id,title_en,title_ar,image',
                'user:id,name,image,rating,account_type',
                'keywords',
                'technologies:id,title'
            ]);

            // ✅ فك ترميز الموقع إن وُجد
            foreach ($results as $order) {
                if (isset($order->location) && is_string($order->location)) {
                    $decoded = json_decode($order->location, true);
                    $order->location = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                }
            }

            return $this->paginationResponse($results, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }










    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        try {
            // Validate the incoming request data
            $data = $request->validated();

            // Create the main order entry
            $order = Order::create($data);

            // Upload the main image (single image in `image` field)
            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable(
                    $request,
                    $order,
                    'images/services',
                    'image' // Main image field
                );
            }

            // Upload additional images from 'images[]'
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $tempRequest = new \Illuminate\Http\Request();
                    $tempRequest->files->set('image', $imageFile);

                    $this->imageservice->ImageUploaderwithvariable(
                        $tempRequest,
                        $order->images(), // pass the hasMany relation
                        'images/services',
                        'image'
                    );
                }
            }
            // تحديث أو إنشاء technologies_used
            $technologies_used = $request->technologies_used;

            if (is_string($technologies_used)) {
                $technologies_used = json_decode($technologies_used, true);
            }

            if (is_array($technologies_used)) {

                foreach ($technologies_used as $technology_used) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($technology_used['id'])) {
                        OrderTechnology::create([
                            'order_id' => $order->id,
                            'technology_id' => $technology_used['id'],
                        ]);
                    }
                }
            }

            // تحديث أو إنشاء Keywords
            $keywords = $request->keywords;

            if (is_string($keywords)) {
                $keywords = json_decode($keywords, true);
            }

            if (is_array($keywords)) {
                foreach ($keywords as $keywordData) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($keywordData['keyword'])) {
                        OrderKeyword::create([
                            'order_id' => $order->id,
                            'keyword' => $keywordData['keyword'],
                        ]);
                    }
                }
            }


            // Handle order_additionals_detaile
            $order_additionals_detaile = $request->order_additionals_detaile;

            if (is_array($order_additionals_detaile)) {
                foreach ($order_additionals_detaile as $order_additional) {

                    // المسار النهائي للملف
                    $file_path = '';

                    // ✅ معالجة رفع الملف إذا وجد
                    if (isset($order_additional['file_path']) && $order_additional['file_path'] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $order_additional['file_path'];

                        // إنشاء اسم فريد للملف
                        $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

                        // تحديد مجلد الحفظ داخل public
                        $destinationPath = public_path('files/orders');

                        // إنشاء المجلد إذا لم يكن موجودًا
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0755, true);
                        }

                        // نقل الملف إلى مجلد public/files/orders
                        $file->move($destinationPath, $fileName);

                        // رابط التحميل المباشر
                        $file_path = url('files/orders/' . $fileName);
                    }

                    // ✅ إنشاء السجل في قاعدة البيانات
                    $order->order_additionals_detaile()->create([
                        'additional_type' => $order_additional['additional_type'] ?? '',
                        'description'     => $order_additional['description'] ?? '',
                        'title'           => $order_additional['title'] ?? '',
                        'file_path'       => $file_path,
                    ]);
                }
            }

            $order->load(['images', 'user', 'category', 'images', 'proposals', 'order_additionals_detaile', 'technologies', 'keywords']);

            return $this->successResponse($order, 201, 'Order Created Successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($orderId)
    {
        try {
            // تحميل الطلب الرئيسي مع العلاقات الكاملة
            $order = Order::withCount('proposals')
                ->with([
                    'category:id,title_en,title_ar,image',
                    'user:id,name,image,email,rating',
                    'provider:id,name,image',
                    'images',
                    'technologies',
                    'order_additionals_detaile',
                    'keywords',
                    'proposals.user:id,name,image,rating'
                ])->findOrFail($orderId);


            if (is_string($order->location)) {
                $order->location = json_decode($order->location);
            }

            // تحميل الطلبات المشابهة مع عدد العروض والبيانات المطلوبة فقط
            $similarOrders = Order::similarTo($order)
                ->with([
                    'category:id,title_en,title_ar'
                ])
                ->select(
                    'id',
                    'title',
                    'description',
                    'category_id',
                    'min_budget',
                    'max_budget',
                    'deadline',
                )->withCount('proposals')
                ->get();

            return $this->successResponse([
                'order' => $order,
                'similar_orders' => $similarOrders
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, $orderId)
    {
        try {
            // Retrieve the service by its ID or fail with 404
            $order = Order::findOrFail($orderId);

            // Validate the incoming request data
            $data = $request->validated();

            // Update the order with the validated data
            $order->update($data);

            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $order, 'images/orders', 'image');
            }

            // Refresh the model instance to get the latest state from the database
            $order->refresh();

            // Return a success response with the updated order
            return $this->successResponse($order, 200);
        } catch (\Exception $e) {
            // Return a server error response in case of exceptions
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function updateStatus(Request $request, $orderId)
    {
        try {
            // Validate that 'status' is present and is a valid string
            $validated = $request->validate([
                'status' => ['required', 'string', 'in:open_for_offers,in_progress,completed,cancelled'],
            ]);

            // Retrieve the order by ID or fail
            $order = Order::findOrFail($orderId);

            // Update only the status
            $order->update([
                'status' => $validated['status'],
            ]);

            // Return the updated order
            return $this->successResponse($order, 200, 'Service status updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->errorResponse($ve->errors(), 422);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($orderId)
    {
        try {
            // جلب الخدمة مع الصور المرتبطة
            $order = Order::with('images')->findOrFail($orderId);

            // حذف الصورة الرئيسية من التخزين إذا موجودة
            if (!empty($order->image)) {
                $this->imageservice->deleteOldImage($order, 'images/orders', 'image');
                // لاحظ إضافة 'image' كاسم العمود إذا دالة الحذف تحتاجها
            }

            // حذف كل الصور الإضافية من التخزين وقاعدة البيانات
            foreach ($order->images as $image) {
                $this->imageservice->deleteOldImage($image, 'images/orders', 'image');
                // نفس الفكرة، تأكد من اسم العمود الذي يحتوي على مسار الصورة
                $image->delete();
            }

            // حذف سجل الخدمة نفسه
            $order->delete();

            return $this->successResponse(null, 200, 'Service and all images deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function CloseOrder(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id'
            ]);

            $user = $request->user();

            $orderId = $request->order_id;
            $order = Order::with('images')->findOrFail($orderId);


            if ($user->id !== $order->user_id) {
                return $this->errorResponse('Unauthorized', 403);
            }

            // حذف الصورة الرئيسية من التخزين إذا موجودة
            if (!empty($order->image)) {
                $this->imageservice->deleteOldImage($order, 'images/orders', 'image');
                // لاحظ إضافة 'image' كاسم العمود إذا دالة الحذف تحتاجها
            }

            // حذف كل الصور الإضافية من التخزين وقاعدة البيانات
            foreach ($order->images as $image) {
                $this->imageservice->deleteOldImage($image, 'images/orders', 'image');
                // نفس الفكرة، تأكد من اسم العمود الذي يحتوي على مسار الصورة
                $image->delete();
            }

            $order->status = 'cancelled';
            $order->closed_at = now();
            $order->save();

            return $this->successResponse($order, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
