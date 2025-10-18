<?php

namespace App\Http\Controllers;

use App\Helpers\TextNormalizer;
use App\Http\Requests\StoreSubCategoryRequest;
use App\Http\Requests\UpdateSubCategoryRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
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
    public function index()
    {
        try {
            $Categories = SubCategory::orderBy('created_at', 'desc')->with('parent:id,title_en,title_ar')->paginate(30);
            if ($Categories->total() === 0) {
                return $this->noContentResponse();
            }
            return $this->paginationResponse($Categories, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function subCategoriesByParent(Request $request)
    {
        try {
            $subCategories = SubCategory::where('parent_id', $request->parent_id)->with('parent:id,title_en,title_ar,icon_name')->paginate(30);
            if ($subCategories->total() == 0) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($subCategories, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function activeSubCategories(Request $request)
    {
        try {

            $state = $request->state;

            $Categories = SubCategory::orderBy('created_at', 'desc')->with('parent:id,title_en,title_ar')->where('is_active', $state)->paginate(30);
            if ($Categories->total() === 0) {
                return $this->noContentResponse();
            }
            return $this->paginationResponse($Categories, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function search(Request $request)
    {
        try {
            $query = $request->input('query');

            if (!$query) {
                return $this->errorResponse([
                    'message' => 'يرجى إدخال كلمة البحث.',
                ], 422);
            }

            // ✅ Normalize Arabic letters
            $normalizedQuery = TextNormalizer::normalizeArabic($query);

            // ✅ SQL replace chain to normalize Arabic columns
            $normalizedSql = TextNormalizer::sqlNormalizeColumn('title_ar');
            // ✅ Execute manual query without Scout
            $results = SubCategory::where(function ($q) use ($normalizedQuery, $normalizedSql) {
                $q->whereRaw("$normalizedSql LIKE ?", ["%$normalizedQuery%"])
                    ->orWhere('title_en', 'LIKE', "%$normalizedQuery%");
            })->with('parent:id,title_en,title_ar')->paginate(30);

            return $this->paginationResponse($results, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function publicSubCategories()
    {
        try {
            $Categories = SubCategory::orderBy('created_at', 'desc')->with('parent:id,title_en,title_ar')->where('is_active', true)->limit(12)->get();
            if ($Categories->isEmpty()) {
                return $this->noContentResponse();
            }
            return $this->successResponse($Categories, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function AllPublicSubCategories()
    {
        try {
            $Categories = SubCategory::orderBy('created_at', 'desc')->with('parent:id,title_en,title_ar')->where('is_active', true)->get();
            if ($Categories->isEmpty()) {
                return $this->noContentResponse();
            }
            return $this->successResponse($Categories, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubCategoryRequest $request)
    {
        try {
            $data = $request->validated();
            $category = new SubCategory();
            $category->fill($data);
            if ($request->has('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $category, 'images/subcategories', 'image');
            }
            return $this->successResponse($category, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = SubCategory::with('parent')->findOrFail($id);
        return $this->successResponse($category, 200);
        try {
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateSubCategoryRequest $request)
    {
        try {
            $category = SubCategory::findOrFail($id);
            $data = $request->validated();
            $category->update($data);
            if ($request->has('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $category, 'images/subcategories');
            }
            return $this->successResponse($category->fresh(), 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function updateState($id, Request $request)
    {
        try {
            $category = SubCategory::findOrFail($id);

            // Get the new value of is_active from the request
            $is_active = $request->is_active;

            // Update using correct array syntax
            $category->update([
                'is_active' => $is_active
            ]);

            // Return the fresh updated model
            return $this->successResponse($category->fresh(), 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $subCategory = SubCategory::findOrFail($id);

            if ($subCategory->image) {
                $this->imageservice->deleteOldImage($subCategory, 'images/subcategories');
            }

            $subCategory->delete();

            return $this->successResponse(['name' => $subCategory->title_en], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
