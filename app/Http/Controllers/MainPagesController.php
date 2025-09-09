<?php

namespace App\Http\Controllers;

use App\Http\Requests\updateSectionRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\mainPages;
use Illuminate\Http\Request;

class MainPagesController extends Controller
{

    use ApiResponse;


    protected $imageservice;

    public function __construct(ImageService $imageService)
    {
        $this->imageservice = $imageService;
    }


    public function getSectionById($id)
    {
        try {
            $section = mainPages::findOrFail($id);

            // تحويل الكائن إلى مصفوفة
            $data = $section->toArray();

            // إزالة الحقول التي لا تبدأ بـ 'column_' أو قيمتها فارغة
            $filtered = collect($data)
                ->filter(function ($value, $key) {
                    return str_starts_with($key, 'column_') && !is_null($value) && $value !== '';
                })
                ->toArray();

            return $this->successResponse($filtered, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function updateSectionById($id, updateSectionRequest $request)
    {
        try {
            // جلب السجل أو إرجاع 404 إذا لم يوجد
            $section = mainPages::findOrFail($id);

            // جلب البيانات بعد التحقق منها من الـ request
            $validatedData = $request->validated();

            // تحديث السجل بالبيانات الجديدة
            $section->update($validatedData);

            // معالجة الصورة إذا تم رفعها
            if ($request->hasFile('column_30')) {
                $this->imageservice->ImageUploaderwithvariable($request, $section, 'images/sections', 'column_7');
            }

            $section->save();

            // إعادة الرد الناجح مع البيانات المحدّثة
            return $this->successResponse($section, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
