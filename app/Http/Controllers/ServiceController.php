<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\Keyword;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServiceFeature;
use App\Models\ServiceKeyword;
use App\Models\ServiceTechnology;
use App\Models\TechnologiesUsed;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Helpers\TextNormalizer;
use App\Models\Category;
use App\Models\PlatformFee;
use App\Models\User;
use App\Models\UserServiceVisibility;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{

    use ApiResponse;

    protected $imageservice;

    public function __construct(ImageService $imageService)
    {
        $this->imageservice = $imageService;
    }



    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = $request->get('query', '');

            // ✅ Normalize the input query
            $normalizedQuery = TextNormalizer::normalizeArabic($query);

            // ✅ SQL normalization expressions for columns
            $normalizedTitle = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(title, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";
            $normalizedDescription = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(description, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";

            // ✅ Start building the query
            $builder = Service::query()
                ->when($query, function ($q) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                    $q->where(function ($subQ) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                        $subQ->whereRaw("$normalizedTitle LIKE ?", ["%$normalizedQuery%"])
                            ->orWhereRaw("$normalizedDescription LIKE ?", ["%$normalizedQuery%"]);
                    });
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    $q->where('status', $request->status);
                })
                ->when($request->filled('category_id'), function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });

            // ✅ Fetch all results
            $results = $builder->get();

            // ✅ Eager load relationships
            $results->load([
                'category:id,title_en,title_ar,image',
                'owner:id,name,image',
                'technologies',
            ]);
            $results->loadCount('reviews');

            // ✅ Manual pagination
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 20;
            $currentResults = $results->slice(($currentPage - 1) * $perPage, $perPage)->values();

            $paginatedResults = new LengthAwarePaginator(
                $currentResults,
                $results->count(),
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            return $this->paginationResponse($paginatedResults, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function ProviderServices(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id'
            ]);
            $services = Service::with(['category:id,title_en,title_ar,image', 'technologies',  'owner:id,name,image', 'images'])
                ->withCount('reviews')
                ->where('user_id', $request->user_id)
                ->get();


            return $this->successResponse($services, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function publishedServices(Request $request)
    {
        try {

            $request->validate([
                'user_id' => 'nullable|exists:users,id'
            ]);

            $query = $request->get('query', '');
            $userId = $request->user_id;

            // ✅ Normalize the input query
            $normalizedQuery = TextNormalizer::normalizeArabic($query);

            // ✅ SQL normalization expressions for columns
            $normalizedTitle = TextNormalizer::sqlNormalizeColumn('title');
            $normalizedDescription = TextNormalizer::sqlNormalizeColumn('description');

            // ✅ Start base query
            $builder = Service::query()
                ->when($query, function ($q) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                    $q->where(function ($subQ) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                        $subQ->whereRaw("$normalizedTitle LIKE ?", ["%$normalizedQuery%"])
                            ->orWhereRaw("$normalizedDescription LIKE ?", ["%$normalizedQuery%"]);
                    });
                });

            // ✅ Eager load relationships
            $builder->with([
                'category',
                'owner:id,image,name',
                'technologies',
            ])->withCount('reviews');

            // ✅ Filter by status
            if ($request->filled('status')) {
                $builder->where('status', $request->status);
            } else {
                $builder->where('status', 'approved');
            }

            // ✅ Filter by multiple categories
            if ($request->filled('category_id')) {
                $categoryIds = explode(',', $request->get('category_id'));
                $builder->whereIn('category_id', $categoryIds);
            }

            // ✅ Filter by price
            $min = $request->get('min_price');
            $max = $request->get('max_price');

            if ($min !== null && $max !== null) {
                $builder->whereBetween('price', [(float) $min, (float) $max]);
            } elseif ($min !== null) {
                $builder->where('price', '>=', (float) $min);
            } elseif ($max !== null) {
                $builder->where('price', '<=', (float) $max);
            }

            if ($request->filled('rating')) {
                $builder->where('rating', '>=', $request->rating);
            }

            // ✅ Order by rating
            $builder->orderBy('rating', 'desc');

            // ✅ Limit or paginate
            if ($request->filled('limit')) {
                $limit = (int) $request->get('limit', 20);
                $results = $builder->take($limit)->get();
                return $this->successResponse($results, 200);
            }

            $results = $builder->paginate(20);


            $results->getCollection()->transform(function ($service) use ($userId) {
                $service->can_view = $service->canBeViewedBy($userId);
                return $service;
            });
            return $this->paginationResponse($results, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function searchServicesAndOrders(Request $request)
    {
        try {
            $type = $request->get('type', 'services'); // services | orders | both
            $limit = (int) $request->get('limit', 12);
            $page = (int) $request->get('page', 1);
            $query = $request->get('query', '');

            // ✅ Normalize input
            $normalizedQuery = TextNormalizer::normalizeArabic($query);

            // ✅ SQL normalization expressions
            $normalizedTitle = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(title, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";
            $normalizedDescription = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(description, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";

            $result = [];

            // ================== ✅ الخدمات ==================
            if ($type === 'services' || $type === 'both') {
                $servicesQuery = Service::query()
                    ->with([
                        'category:id,image,title_en,title_ar',
                        'owner:id,image,name',
                        'technologies'
                    ])
                    ->withCount('reviews')
                    ->when($request->filled('status'), function ($builder) use ($request) {
                        $builder->where('status', $request->status);
                    }, function ($builder) {
                        $builder->where('status', 'approved');
                    })
                    ->when($request->filled('category_id'), function ($builder) use ($request) {
                        $categoryIds = explode(',', $request->get('category_id'));
                        $builder->whereIn('category_id', $categoryIds);
                    })
                    ->when(!empty($normalizedQuery), function ($builder) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                        $builder->where(function ($q) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                            $q->whereRaw("$normalizedTitle LIKE ?", ['%' . strtolower($normalizedQuery) . '%'])
                                ->orWhereRaw("$normalizedDescription LIKE ?", ['%' . strtolower($normalizedQuery) . '%']);
                        });
                    })
                    ->when($request->filled('min_price') || $request->filled('max_price'), function ($builder) use ($request) {
                        $min = $request->get('min_price');
                        $max = $request->get('max_price');
                        if ($min !== null && $max !== null) {
                            $builder->whereBetween('price', [(float) $min, (float) $max]);
                        } elseif ($min !== null) {
                            $builder->where('price', '>=', (float) $min);
                        } elseif ($max !== null) {
                            $builder->where('price', '<=', (float) $max);
                        }
                    })
                    ->orderBy('rating', 'desc');

                $services = $servicesQuery->paginate($limit, ['*'], 'page', $page);
                $result['services'] = [
                    'data' => $services->items(),
                    'currentPage' => $services->currentPage(),
                    'lastPage' => $services->lastPage(),
                    'totalItems' => $services->total(),
                ];
                $result['total'] = $services->total();
            }

            // ================== ✅ الطلبات ==================
            if ($type === 'orders' || $type === 'both') {
                $ordersQuery = Order::select([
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
                    ->whereNotIn('status', ['completed', 'cancelled', 'in_progress'])
                    ->when(!empty($normalizedQuery), function ($builder) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                        $builder->where(function ($q) use ($normalizedQuery, $normalizedTitle, $normalizedDescription) {
                            $q->whereRaw("$normalizedTitle LIKE ?", ['%' . strtolower($normalizedQuery) . '%'])
                                ->orWhereRaw("$normalizedDescription LIKE ?", ['%' . strtolower($normalizedQuery) . '%']);
                        });
                    })
                    ->when($request->filled('status') && !in_array($request->status, ['completed', 'cancelled', 'in_progress']), function ($builder) use ($request) {
                        $builder->where('status', $request->status);
                    })
                    ->when($request->filled('category_id'), function ($builder) use ($request) {
                        $categoryIds = explode(',', $request->get('category_id'));
                        $builder->whereIn('category_id', $categoryIds);
                    })
                    ->when($request->filled('min_price') || $request->filled('max_price'), function ($builder) use ($request) {
                        $minPrice = $request->get('min_price');
                        $maxPrice = $request->get('max_price');
                        if (!is_null($minPrice) && !is_null($maxPrice)) {
                            $builder->where('min_budget', '>=', $minPrice)
                                ->where('max_budget', '<=', $maxPrice);
                        } elseif (!is_null($minPrice)) {
                            $builder->where('min_budget', '>=', $minPrice);
                        } elseif (!is_null($maxPrice)) {
                            $builder->where('max_budget', '<=', $maxPrice);
                        }
                    })
                    ->orderBy('created_at', 'desc');

                $orders = $ordersQuery->paginate($limit, ['*'], 'page', $page);
                $orders->loadCount(['proposals', 'order_additionals_detaile']);
                $orders->load([
                    'category:id,title_en,title_ar,image',
                    'user:id,name,image,rating,account_type',
                    'keywords',
                    'technologies:id,title',
                ]);

                foreach ($orders as $order) {
                    if (isset($order->location) && is_string($order->location)) {
                        $decoded = json_decode($order->location, true);
                        $order->location = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                    }
                }

                $result['orders'] = [
                    'data' => $orders->items(),
                    'currentPage' => $orders->currentPage(),
                    'lastPage' => $orders->lastPage(),
                    'totalItems' => $orders->total(),
                ];

                if ($type === 'both') {
                    $result['total'] = ($result['total'] ?? 0) + $orders->total();
                } else {
                    $result['total'] = $orders->total();
                }
            }

            return $this->successResponse($result, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function activeServices()
    {
        try {
            $services = Service::where('active', 1)
                ->with(['category', 'owner:id,name,image', 'keywords', 'technologies:id,title'])
                ->limit(10)
                ->get();


            return $this->successResponse($services, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        try {
            // Validate the incoming request data
            $data = $request->validated();
            $order = Service::max('order') ?? 0;
            $data['order'] = $order + 1;
            $platformFee = PlatformFee::findOrFail(1);

            // Create the service
            $serviceData = collect($data)->except(['image', 'contact_fee', 'platform_fee', 'platform_fee_type'])->toArray();

            $service = Service::create($serviceData);

            $service->update([
                'contact_fee' => $platformFee->contact_fee,
                'platform_fee' => $platformFee->platform_fee,
                'platform_fee_type' => $platformFee->platform_fee_type,
            ]);

            // التعامل مع الصورة الرئيسية
            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $service, 'images/services', 'image');
            }

            // Upload additional images from 'images[]'
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    if (!$imageFile->isValid()) {
                        continue;
                    }
                    $tempRequest = new \Illuminate\Http\Request();
                    $tempRequest->files->set('image', $imageFile);

                    $this->imageservice->ImageUploaderwithvariable(
                        $tempRequest,
                        $service->images(),
                        'images/services',
                        'image'
                    );
                }
            }

            // إنشاء Addons
            $addons = $request->addons;
            if (is_string($addons)) {
                $addons = json_decode($addons, true);
            }
            if (is_array($addons)) {
                foreach ($addons as $addonData) {
                    $service->addons()->create([
                        'title' => $addonData['title'] ?? '',
                        'description' => $addonData['description'] ?? '',
                        'price' => $addonData['price'] ?? 0,
                        'extra_days' => $addonData['extra_days'] ?? 0,
                    ]);
                }
            }

            // إنشاء features
            $features = $request->features;
            if (is_string($features)) {
                $features = json_decode($features, true);
            }
            if (is_array($features)) {
                foreach ($features as $featureData) {
                    if (!empty($featureData['title'])) {
                        ServiceFeature::create([
                            'service_id' => $service->id,
                            'title' => $featureData['title'],
                        ]);
                    }
                }
            }

            // إنشاء technologies_used
            $technologies_used = $request->technologies_used;
            if (is_string($technologies_used)) {
                $technologies_used = json_decode($technologies_used, true);
            }
            if (is_array($technologies_used)) {
                foreach ($technologies_used as $technology_used) {
                    if (!empty($technology_used['id'])) {
                        ServiceTechnology::create([
                            'service_id' => $service->id,
                            'technology_id' => $technology_used['id'],
                        ]);
                    }
                }
            }

            // إنشاء keywords
            $keywords = $request->keywords;
            if (is_string($keywords)) {
                $keywords = json_decode($keywords, true);
            }
            if (is_array($keywords)) {
                foreach ($keywords as $keywordData) {
                    if (!empty($keywordData['keyword'])) {
                        ServiceKeyword::create([
                            'service_id' => $service->id,
                            'keyword' => $keywordData['keyword'],
                        ]);
                        Log::info('Inserted new keyword', ['service_id' => $service->id, 'keyword' => $keywordData['keyword']]);
                    } else {
                        Log::warning('Keyword skipped because it was empty', ['data' => $keywordData]);
                    }
                }
            }

            // Refresh and load relations
            $finalData = $service->refresh()->load([
                'category:id,title_en,title_ar,image',
                'owner:id,name,image',
                'images',
                'addons',
                'keywords:id,service_id,keyword',
                'features',
                'technologies'
            ]);

            return $this->successResponse($finalData, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function canViewService(Request $request, $serviceId)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id'
            ]);

            $userId = $request->user_id;
            $user   = User::find($userId);

            if ($user && $user->role === 'admin') {
                $canView = true;
            } else {
                $isexist = UserServiceVisibility::where('user_id', $userId)
                    ->where('service_id', $serviceId)
                    ->exists();
                $canView = $isexist;
            }

            return response()->json([
                'success' => true,
                'can_view' => $canView
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Request $request, $serviceId)
    {
        try {
            $request->validate([
                'user_id' => 'nullable|exists:users,id'
            ]);

            $userId = $request->user_id;
            $user = User::find($userId);

            $service = Service::with([
                'category:id,title_en,title_ar,image,bg_color',
                'owner:id,name,image,rating',
                'images',
                'addons',
                'keywords:id,service_id,keyword',
                'features',
                'technologies'
            ])->findOrFail($serviceId);

            if ($user && $user->role === 'admin') {
                $service->can_view = true;
            } elseif ($userId) {
                // ✅ استخدام الدالة من موديل Service
                $service->can_view = $service->canBeViewedBy($userId);
            } else {
                // Guest (بدون user_id)
                $service->can_view = false;
            }

            if (is_string($service->location)) {
                $service['location'] = json_decode($service->location);
            } else {
                $service['location'] = $service->location;
            }

            return $this->successResponse($service, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }






    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, $serviceId)
    {
        try {
            // Retrieve the service by its ID or fail with 404
            $service = Service::findOrFail($serviceId);

            // Validate the incoming request data
            $data = $request->validated();

            // Update the service with the validated data
            $service->update($data);


            $deleted_images = $request->deleted_images;

            if (is_string($deleted_images)) {
                $deleted_images = json_decode($deleted_images, true);
            }

            if (is_array($deleted_images)) {
                foreach ($deleted_images as $imageUrl) {
                    $imagePath = parse_url($imageUrl, PHP_URL_PATH); // حذف الدومين من الرابط
                    $imageRelativePath = ltrim(str_replace('/storage/', '', $imagePath), '/'); // مسار داخل storage/app/public

                    $imageModel = $service->images()->where('image', 'like', '%' . $imageRelativePath)->first();
                    if ($imageModel) {
                        Storage::disk('public')->delete($imageRelativePath); // حذف من التخزين
                        $imageModel->delete(); // حذف من قاعدة البيانات
                    }
                }
            }

            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $service, 'images/services', 'image');
            }

            // Upload additional images from 'images[]'
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    if (!$imageFile->isValid()) {
                        continue;
                    }
                    // Create temporary request
                    $tempRequest = new \Illuminate\Http\Request();
                    $tempRequest->files->set('image', $imageFile);

                    $this->imageservice->ImageUploaderwithvariable(
                        $tempRequest,
                        $service->images(), // hasMany relation
                        'images/services',
                        'image'
                    );
                }
            }

            // تحديث أو إنشاء Addons
            $addons = $request->addons;

            if (is_string($addons)) {
                $addons = json_decode($addons, true);
            }

            if (is_array($addons)) {
                foreach ($addons as $addonData) {
                    if (isset($addonData['id'])) {
                        // تحديث موجود
                        $addon = $service->addons()->find($addonData['id']);
                        if ($addon) {
                            $addon->update([
                                'title' => $addonData['title'] ?? '',
                                'description' => $addonData['description'] ?? '',
                                'price' => $addonData['price'] ?? 0,
                                'extra_days' => $addonData['extra_days'] ?? 0,
                            ]);
                        }
                    } else {
                        // إنشاء جديد
                        $service->addons()->create([
                            'title' => $addonData['title'] ?? '',
                            'description' => $addonData['description'] ?? '',
                            'price' => $addonData['price'] ?? 0,
                            'extra_days' => $addonData['extra_days'] ?? 0,
                        ]);
                    }
                }
            }

            // حذف addons المحذوفة
            $deleted_addons = $request->deleted_addons;

            if (is_string($deleted_addons)) {
                $deleted_addons = json_decode($deleted_addons, true);
            }

            if (is_array($deleted_addons)) {
                $service->addons()->whereIn('id', $deleted_addons)->delete();
            }


            // ✅ تحديث أو إنشاء service features
            $features = $request->features;
            if (is_string($features)) {
                $features = json_decode($features, true);
            }

            if (is_array($features)) {
                ServiceFeature::where('service_id', $service->id)->delete();
                foreach ($features as $featureData) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($featureData['title'])) {
                        ServiceFeature::create([
                            'service_id' => $service->id,
                            'title' => $featureData['title'],
                        ]);
                    }
                }
            }



            // تحديث أو إنشاء technologies_used
            $technologies_used = $request->technologies_used;

            if (is_string($technologies_used)) {
                $technologies_used = json_decode($technologies_used, true);
            }

            if (is_array($technologies_used)) {

                // حذف الكلمات القديمة المرتبطة بالخدمة فقط
                ServiceTechnology::where('service_id', $service->id)->delete();

                foreach ($technologies_used as $technology_used) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($technology_used['id'])) {
                        ServiceTechnology::create([
                            'service_id' => $service->id,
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

                // حذف الكلمات القديمة المرتبطة بالخدمة
                ServiceKeyword::where('service_id', $service->id)->delete();

                foreach ($keywords as $keywordData) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($keywordData['keyword'])) {
                        ServiceKeyword::create([
                            'service_id' => $service->id,
                            'keyword' => $keywordData['keyword'],
                        ]);
                        Log::info('Inserted new keyword', ['service_id' => $service->id, 'keyword' => $keywordData['keyword']]);
                    } else {
                        Log::warning('Keyword skipped because it was empty', ['data' => $keywordData]);
                    }
                }
            }

            // Refresh the model instance to get the latest state from the database
            $finalData = $service->refresh()->load([
                'category:id,title_en,title_ar,image',
                'owner:id,name,image',
                'images',
                'addons',
                'keywords:id,service_id,keyword',
                'features',
                'technologies'
            ]);

            // Return a success response with the updated service
            return $this->successResponse($finalData, 200);
        } catch (\Exception $e) {
            // Return a server error response in case of exceptions
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    public function updateStatus(Request $request, $serviceId)
    {
        try {
            // Validate that 'status' is present and is a valid string
            $validated = $request->validate([
                'status' => ['required', 'string', 'in:pending,approved,rejected,suspended'],
            ]);

            // Retrieve the service by ID or fail
            $service = Service::findOrFail($serviceId);

            // Update only the status
            $service->update([
                'status' => $validated['status'],
            ]);

            // Return the updated service
            return $this->successResponse($service, 200, 'Service status updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->errorResponse($ve->errors(), 422);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($serviceId)
    {
        try {
            // جلب الخدمة مع الصور المرتبطة
            $service = Service::with('images')->findOrFail($serviceId);

            // حذف الصورة الرئيسية من التخزين إذا موجودة
            if (!empty($service->image)) {
                $this->imageservice->deleteOldImage($service, 'images/services');
                // لاحظ إضافة 'image' كاسم العمود إذا دالة الحذف تحتاجها
            }

            // حذف كل الصور الإضافية من التخزين وقاعدة البيانات
            if ($service->images) {
                foreach ($service->images as $image) {
                    $this->imageservice->deleteOldImage($image, 'images/services');
                    $image->delete();
                }
            }

            // ===== 3. Delete related technologies (pivot table or custom model) =====
            ServiceTechnology::where('service_id', $service->id)->delete();

            // ===== 4. Delete related keywords =====
            $service->keywords()->delete();

            // ===== 5. Delete related addons =====
            $service->addons()->delete();


            // ===== 6. Delete related features =====
            $service->features()->delete();

            // حذف سجل الخدمة نفسه
            $service->delete();

            return $this->successResponse(null, 200, 'Service and all images deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function allKeywords()
    {
        try {
            $keywords = Keyword::with('category')->get();
            return $this->successResponse($keywords, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    // إضافة Keyword جديد
    public function addKeyword(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        try {
            $keyword = Keyword::create([
                'keyword' => $request->keyword,
                'category_id' => $request->category_id,
            ]);

            return $this->successResponse($keyword, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function updateKeyword($id, Request $request)
    {
        $request->validate([
            'keyword' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
        ]);

        try {

            $keyword = Keyword::findOrFail($id);

            $keyword->update([
                'keyword' => $request->keyword,
                'category_id' => $request->category_id,
            ]);
            $keyword->load('category');
            return $this->successResponse($keyword, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    // حذف Keyword
    public function destroykeyword($id)
    {
        try {
            $keyword = Keyword::findOrFail($id);
            $keyword->delete();

            return $this->successResponse(null, 204);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function allTechnologies()
    {
        try {
            $technologies_used = TechnologiesUsed::with('category')->get();
            return $this->successResponse($technologies_used, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    // إضافة Technology جديد
    public function updateTechnologie($id, Request $request)
    {
        $request->validate([
            'title' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
        ]);

        try {

            $technology = TechnologiesUsed::findOrFail($id);

            $technology->update([
                'title' => $request->title,
                'category_id' => $request->category_id,
            ]);
            $technology->load('category');
            return $this->successResponse($technology, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
    public function addTechnologie(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        try {
            $technology = TechnologiesUsed::create([
                'title' => $request->title,
                'category_id' => $request->category_id,
            ]);

            return $this->successResponse($technology, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    // حذف Technology
    public function destroyTechnologie($id)
    {
        try {
            $technology = TechnologiesUsed::findOrFail($id);
            $technology->delete();

            return $this->successResponse(null, 204);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function unifyFees(Request $request)
    {

        $request->validate([
            'contact_fee' => 'nullable|numeric',
            'platform_fee' => 'nullable|numeric',
            'platform_fee_type' => 'nullable|string',
        ]);

        try {
            // جلب إعدادات العمولة من الجدول الأساسي
            $platformFee = PlatformFee::findOrFail(1);

            // تحديث كل الخدمات بالعمولة الحالية
            $contactFee = isset($request->contact_fee) ? $request->contact_fee : $platformFee->contact_fee;
            $platformFeeValue = isset($request->platform_fee) ? $request->platform_fee : $platformFee->platform_fee;
            $platformFeeType = isset($request->platform_fee_type) ? $request->platform_fee_type : $platformFee->platform_fee_type;
            $platformClientOrderFee = isset($request->client_order_fee) ? $request->client_order_fee : $platformFee->client_order_fee;
            $platformClientOrderFeeType = isset($request->client_order_fee_type) ? $request->client_order_fee_type : $platformFee->client_order_fee_type;

            Category::query()->update([
                'contact_fee' => $contactFee,
                'platform_fee' => $platformFeeValue,
                'platform_fee_type' => $platformFeeType,
                'client_order_fee' => $platformClientOrderFee,
                'client_order_fee_type' => $platformClientOrderFeeType,
            ]);


            return $this->successResponse([
                'message' => 'All services fees have been unified successfully.',
                'contact_fee' => $platformFee->contact_fee,
                'platform_fee' => $platformFee->platform_fee,
                'platform_fee_type' => $platformFee->platform_fee_type,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
