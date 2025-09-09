<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Mail\VerifyEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Helpers\TextNormalizer;

class UserController extends Controller
{
    use ApiResponse;

    protected $imageservice;

    public function __construct(ImageService $imageService)
    {
        $this->imageservice = $imageService;
    }



    public function index() // admin Route
    {
        try {
            $users = User::orderBy('created_at', 'desc')
                ->select('id', 'name', 'image', 'email',  'phone', 'role', 'status',  'gender', 'created_at')
                ->paginate(30);

            if ($users->isEmpty()) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($users, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getProvidersServices()
    {
        try {
            $users = User::orderBy('created_at', 'desc')
                ->select('id', 'name', 'image', 'email', 'phone', 'role', 'status', 'gender', 'created_at')
                ->where('account_type', 'provider')
                ->withCount('services') // عدد الخدمات
                ->withAvg('services', 'rating') // متوسط التقييم
                ->paginate(30);

            if ($users->isEmpty()) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($users, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getProviderProfile(Request $request)
    {
        try {
            $request->validate([
                'provider_id' => 'required|exists:users,id'
            ]);

            $provider = User::where('id', $request->provider_id)
                ->where('account_type', 'provider')
                ->first();


            if (!$provider) {
                $user = User::where('id', $request->provider_id)->select(['id', 'name'])
                    ->firstOrFail();
                return $this->successResponse($user, 200);
            }

            return $this->successResponse($provider, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }






    public function showProviderDetails($userId)
    {
        try {
            $user = User::select('id', 'name', 'image', 'email', 'phone', 'role', 'status', 'gender', 'created_at')
                ->where('account_type', 'provider')
                ->where('id', $userId)
                ->withCount('services') // عدد الخدمات
                ->withAvg('services', 'rating') // متوسط التقييم
                ->with(['services' => function ($query) {
                    $query->select('id', 'user_id', 'title', 'description', 'price', 'delivery_time', 'image', 'rating', 'orders_count', 'status');
                }])
                ->first();

            if (!$user) {
                return $this->notFoundResponse('Provider not found');
            }

            return $this->successResponse($user, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    public function getUserServices($userId)
    {
        try {
            $user = User::with('services')->findOrFail($userId);

            if ($user->services->isEmpty()) {
                return $this->noContentResponse();
            }

            return $this->successResponse($user->services, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function store(StoreUserRequest $request)
    {
        try {
            $data = $request->validated();

            // تشفير كلمة المرور إن وجدت
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            // إنشاء المستخدم وملء البيانات
            $user = User::create($data);

            // معالجة الصورة إذا تم رفعها
            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $user, 'images/users', 'image');
            }

            return $this->successResponse($user, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    public function show($id)
    {
        try {
            $user = User::findOrFail($id);
            return $this->successResponse($user, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $user = User::findOrFail($id);

            // تحديث كلمة المرور بعد التحقق من وجودها
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            if (isset($data['location']) && is_string($data['location'])) {
                $data['location'] = json_decode($data['location'], true);
            }

            // تحديث البيانات
            $user->update($data);

            // تحديث الصورة إذا تم رفع صورة جديدة
            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $user, 'images/users', 'image');
            }

            if ($request->has('skills')) {
                $skills = json_decode($request->skills, true);

                // حذف المهارات القديمة
                $user->skills()->delete();

                // إدخال المهارات الجديدة
                foreach ($skills as $skill) {
                    $user->skills()->create([
                        'skill_name' => $skill['skill_name'],
                        'level' => $skill['level'] ?? null,
                        'years_experience' => $skill['years_experience'] ?? null,
                        'provider_id' => $user->id,
                    ]);
                }
            }

            return $this->successResponse($user->fresh(), 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    public function destroy($id) // admin route
    {
        try {
            $user = User::findOrFail($id);

            // حذف الصورة إذا وُجدت
            if (!empty($user->image)) {
                $this->imageservice->deleteOldImage($user, 'images/users');
            }

            $user->delete();

            return $this->successResponse(['name', $user->name], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    public function searchForUsersByName(Request $request)
    {
        try {
            $query = $request->input('query');

            if (!$query) {
                return $this->errorResponse([
                    'message' => 'يرجى إدخال كلمة البحث.',
                ], 422);
            }

            // ✅ Normalize the search term (e.g. هوي -> هوية)
            $normalizedQuery = TextNormalizer::normalizeArabic($query);

            // ✅ SQL string to normalize Arabic letters in the database fields
            $normalizedName = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(name, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";
            $normalizedAbout = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(about, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";

            // ✅ Execute the search query manually
            $results = User::where(function ($q) use ($normalizedQuery, $normalizedName, $normalizedAbout) {
                $q->whereRaw("$normalizedName LIKE ?", ["%$normalizedQuery%"])
                    ->orWhereRaw("$normalizedAbout LIKE ?", ["%$normalizedQuery%"]);
            })->paginate(30);

            return $this->paginationResponse($results, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function searchForProvidersByName(Request $request)
    {
        try {
            $query = $request->input('query');

            if (!$query) {
                return $this->errorResponse([
                    'message' => 'يرجى إدخال كلمة البحث.',
                ], 422);
            }

            // ✅ Normalize the search term (e.g. هوي -> هوية)
            $normalizedQuery = TextNormalizer::normalizeArabic($query);

            // ✅ SQL string to normalize Arabic letters in the database fields
            $normalizedName = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(name, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";
            $normalizedAbout = "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(about, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و'))";

            // ✅ Execute the search query only for providers
            $results = User::where('account_type', 'provider')
                ->where(function ($q) use ($normalizedQuery, $normalizedName, $normalizedAbout) {
                    $q->whereRaw("$normalizedName LIKE ?", ["%$normalizedQuery%"])
                        ->orWhereRaw("$normalizedAbout LIKE ?", ["%$normalizedQuery%"]);
                })
                ->paginate(30);

            return $this->paginationResponse($results, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }





    public function getUsersIds() // admin Route
    {
        try {
            // استخدام cursor() لتحميل البيانات بشكل تدريجي
            $usersIds = User::cursor()->pluck('id')->toArray();

            // التحقق من وجود بيانات
            if (empty($usersIds)) {
                return $this->noContentResponse();
            }

            return $this->successResponse(array_values($usersIds), 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getProvidersIds() // admin Route
    {
        try {
            // ✅ استخدام cursor() لتحميل البيانات تدريجيًا فقط للمقدمين (providers)
            $providersIds = User::where('account_type', 'provider')
                ->cursor()
                ->pluck('id')
                ->toArray();

            // ✅ التحقق من وجود بيانات
            if (empty($providersIds)) {
                return $this->noContentResponse();
            }

            return $this->successResponse(array_values($providersIds), 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function getUsersCount()
    {
        try {
            $usersCount = User::count();
            return $this->successResponse($usersCount, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function checkPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        try {
            $user = User::findOrFail($id);

            if (Hash::check($request->password, $user->password)) {
                return $this->successResponse(['Message' => 'Password is Correct'], 'Done', 200);
            } else {
                return $this->errorResponse("Incorrect Password", ['message' => 'Password does not match'], 401);
            }
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function sendVerifyEmail(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return $this->notFoundResponse("User Not Found With This Email");
            }

            if ($user->email_verified_at) {
                return response()->json(['message' => 'تم تفعيل الحساب مسبقًا.'], 400);
            } else {
                // إنشاء رمز تحقق جديد
                $user->email_verification_token = sha1(time());
                $user->save();

                Mail::to($user->email)->send(new VerifyEmail($user));

                return response()->json(['message' => "Email Send Successfully"]);
            }
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function verifyEmail($id, Request $request)
    {
        try {
            $user =  User::find($id);

            if (!$user) {
                return response()->json(['message' => 'الحساب غير موجود.'], 404);
            }

            if ($user->email_verified_at) {
                return response()->json(['message' => 'تم تفعيل الحساب مسبقًا.'], 400);
            }

            if ($user->email_verification_token !== $request->token) {
                return response()->json(['message' => 'رمز التحقق غير صالح.'], 400);
            }


            // تحديث حالة الحساب وتفعيل البريد
            $user->email_verified_at = now();
            $user->email_verification_token = null; // إزالة التوكن بعد الاستخدام
            $user->save();

            // إعادة التوجيه إلى الموقع بعد التفعيل
            return redirect('http://localhost:3000')->with('success', 'تم تفعيل حسابك بنجاح!');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
