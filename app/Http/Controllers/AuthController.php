<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Mail\SendOTPCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{

    use ApiResponse;

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }


    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // البحث عن المستخدم أو إنشائه إذا لم يكن موجودًا
            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'social_id' => $googleUser->getId(),
                    'social_type' => "google",
                    'image' => $googleUser->getAvatar(),
                    'password' => Hash::make(Str::random(16)), // كلمة مرور عشوائية مشفرة
                ]
            );

            // تحديث بيانات المستخدم فقط إذا لم تكن لديه صورة مسبقًا
            if (!$user->image) {
                $user->update(['image' => $googleUser->getAvatar()]);
            }


            // 🛑 التحقق من حالة الحساب
            if ($user->status === 'banned') {
                $errorMessage = "تم حظر حسابك من قبل الإدارة. يرجى التواصل مع الدعم.";
                return redirect(env("FRONTEND_URL") . "/login?error=" . urlencode($errorMessage));
            }

            if ($user->status === 'inactive') {
                $errorMessage = "حسابك غير مفعل حاليًا. يرجى تفعيل الحساب أولاً.";
                return redirect(env("FRONTEND_URL") . "/login?error=" . urlencode($errorMessage));
            }


            // إنشاء توكن الوصول
            $token = $user->createToken('auth_token')->plainTextToken;

            // التحقق مما إذا كان الطلب عبر JavaScript
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Login successful',
                    'user' => $user,
                    'token' => $token,
                ], 200);
            }

            // إعادة التوجيه إلى الواجهة الأمامية
            return redirect(env("FRONTEND_URL") . "/ar/auth/callback?token=$token");
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Google login failed',
                    'error' => $e->getMessage(),
                ], 500);
            }

            // إعادة التوجيه مع رسالة خطأ
            return redirect(env("FRONTEND_URL") . "/ar/auth/callback?error=" . urlencode($e->getMessage()));
        }
    }





    public function login(Request $request)
    {
        try {
            $validation  = Validator::make($request->all(), [
                'email' => 'required',
                'password' => 'required|string'
            ]);

            if ($validation->fails()) {
                return response()->json([
                    'errors' => $validation->errors()
                ], 422);
            }

            $user = User::where('email', $request->email)->with('skills')->first();

            if (!$user) {
                return response()->json([
                    'errors' => [
                        'email' => [
                            'ar' => "الحساب غير موجود ضمن حسابات المنصة يرجى التأكد من الحساب مره اخرى",
                            'en' => "The account is not included in the platform accounts. Please check the account again."
                        ]
                    ],
                    'message' => [
                        'ar' => "الحساب غير موجود ضمن حسابات المنصة يرجى التأكد من الحساب مره اخرى",
                        'en' => "The account is not included in the platform accounts. Please check the account again."
                    ]
                ], 401);
            }

            // Check password
            if ($user && Hash::check($request->password, $user->password)) {

                // تحقق من حالة الحساب
                if ($user->status !== 'active') {
                    $statusMessages = [
                        'inactive' => [
                            'ar' => "حسابك غير مفعل حالياً. يرجى تفعيل الحساب للتمكن من تسجيل الدخول.",
                            'en' => "Your account is currently inactive. Please activate your account to log in."
                        ],
                        'banned' => [
                            'ar' => "تم حظر حسابك. يرجى التواصل مع الدعم لمزيد من التفاصيل.",
                            'en' => "Your account has been banned. Please contact support for more details."
                        ]
                    ];

                    return response()->json([
                        'errors' => [
                            'status' => $statusMessages[$user->status] ?? [
                                'ar' => "حالة الحساب غير صالحة.",
                                'en' => "Invalid account status."
                            ]
                        ],
                        'message' => 'Account status issue'
                    ], 403); // 403 Forbidden
                }

                // في حالة الحساب نشط
                $token = $user->createToken('auth_token')->plainTextToken;
                $cookie = Cookie::make(
                    'auth_token',
                    $token,
                    60 * 72,           // 3 أيام
                    '/',
                    request()->getHost(),
                    false,             // secure = false (لو شغال http في localhost)
                    true,              // httpOnly
                    false,             // raw
                    'None'             // SameSite=None
                );

                // Then count unread messages
                $unreadMessagesCount = $user->receivedMessages()
                    ->where('is_read', false)
                    ->count();

                // Then count unread notifications
                $unreadNoftificationsCount = $user->notifications()
                    ->where('is_read', false)
                    ->count();

                return response()->json([
                    'message' => 'User login successful',
                    'token' => $token,
                    'user' => $user,
                    'unread_count' => $unreadMessagesCount,
                    'unread_notifications_count' => $unreadNoftificationsCount,
                    'type' => 'user',
                ])->withCookie($cookie);
            }

            // في حالة فشل كلمة المرور
            return response()->json(['message' => 'Invalid email or password'], 401);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }





    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json(['message' => 'User not authenticated'], 401);
            }

            // حذف التوكن من قاعدة البيانات
            $user->currentAccessToken()->delete();

            // مسح الكوكي من المتصفح
            return response()->json([
                'message' => 'Logged out successfully'
            ], 200)->cookie(
                'auth_token',
                '',
                -1, // وقت منتهي → يمسح الكوكي
                '/',
                '',
                false,
                true,
                false,
                'Lax'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function getCurrentUser(Request $request)
    {
        try {
            $user = $request->user()->load('skills');

            // Check if user is authenticated first
            if (!$user) {
                return response()->json(['message' => 'User not authenticated'], 401);
            }

            // Then count unread messages
            $unreadMessagesCount = $user->receivedMessages()
                ->where('is_read', false)
                ->count();

            // Then count unread notifications
            $unreadNoftificationsCount = $user->notifications()
                ->where('is_read', false)
                ->count();


            return response()->json([
                'data' => $user,
                'unread_count' => $unreadMessagesCount,
                'unread_notifications_count' => $unreadNoftificationsCount
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function sendOTP(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
            ]);

            $email = $request->email;
            $otp = $this->generateOTP();

            // حفظ أو تحديث OTP في جدول password_reset_tokens
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => $otp,
                    'created_at' => Carbon::now()
                ]
            );

            // إرسال البريد
            Mail::to($email)->send(new SendOTPCode($otp));

            return response()->json([
                'message' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني.'
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:5'
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->otp)
            ->first();

        if (!$record) {
            return response()->json(['message' => 'الكود غير صحيح.'], 422);
        }

        // تحقق من صلاحية الكود (5 دقائق)
        if (Carbon::now()->diffInMinutes($record->created_at) > 5) {
            return response()->json(['message' => 'انتهت صلاحية الكود.'], 422);
        }

        return response()->json(['message' => 'تم التحقق بنجاح.']);
    }


    public function resetPassword(Request $request)
    {
        // 1 - Validate inputs
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 2 - Check OTP from password_reset_tokens
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->otp)
            ->first();

        if (!$resetRecord) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP'
            ], 400);
        }

        // 3 - Update user password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // 4 - Delete OTP after use
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Password has been reset successfully'
        ]);
    }





    private function generateOTP($length = 5)
    {
        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= mt_rand(0, 9);
        }
        return $otp;
    }
}
