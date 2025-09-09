<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProviderProjectRequest;
use App\Http\Requests\UpdateProviderProjectRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\ProviderProject;
use App\Models\ProviderProjectKeyword;
use App\Models\ProviderProjectTechnology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProviderProjectController extends Controller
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
            $projects = ProviderProject::orderBy('created_at', 'desc')->paginate(16);
            if ($projects->isEmpty()) {
                return $this->noContentResponse();
            }
            return $this->paginationResponse($projects, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function providerProjects(Request  $request)
    {
        try {
            $request->validate([
                'provider_id' => 'required|exists:users,id'
            ]);

            $providerId = $request->provider_id;

            $projects = ProviderProject::where('provider_id', $providerId)->with([
                'category:id,title_en,title_ar,image',
                'provider:id,name,image,rating',
                'images',
                'keywords:id,project_id,keyword',
                'technologies'
            ])->orderBy('created_at', 'desc')->paginate(12);

            return $this->paginationResponse($projects, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProviderProjectRequest $request)
    {
        try {
            $data = $request->validated();
            $project = ProviderProject::create($data);

            // التعامل مع الصورة الرئيسية
            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $project, 'images/providers-projects', 'image');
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
                        $project->images(),
                        'images/services',
                        'image'
                    );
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
                        ProviderProjectTechnology::create([
                            'project_id' => $project->id,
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
                        ProviderProjectKeyword::create([
                            'project_id' => $project->id,
                            'keyword' => $keywordData['keyword'],
                        ]);
                    }
                }
            }


            $finalData = $project->refresh()->load([
                'category:id,title_en,title_ar,image',
                'provider:id,name,image',
                'images',
                'keywords:id,project_id,keyword',
                'technologies'
            ]);

            return $this->successResponse($finalData, 201);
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
                'project_id' => 'required|exists:provider_projects,id'
            ]);

            $projectId = $request->project_id;

            $project = ProviderProject::with([
                'category:id,title_en,title_ar,image',
                'provider:id,name,image,rating',
                'images',
                'keywords:id,project_id,keyword',
                'technologies'
            ])->findOrFail($projectId);


            return $this->successResponse($project, 200);
        } catch (\Exception $e) {
            // Return a server error response in case of exceptions
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProviderProjectRequest $request)
    {
        try {
            $projectId = $request->project_id;
            // Retrieve the service by its ID or fail with 404
            $project = ProviderProject::findOrFail($projectId);

            // Validate the incoming request data
            $data = $request->validated();

            // Update the service with the validated data
            $project->update($data);

            $deleted_images = $request->deleted_images;

            if (is_array($deleted_images)) {
                foreach ($deleted_images as $deletedImage) {
                    // الصورة الآن سلسلة JSON — نحولها إلى مصفوفة
                    $decoded = json_decode($deletedImage, true);

                    $imageId = $decoded['id'] ?? null;
                    $imageUrl = $decoded['image'] ?? null;

                    if ($imageUrl) {
                        $filename = basename(parse_url($imageUrl, PHP_URL_PATH));
                        $filePath = public_path('images/providers-projects/' . $filename);

                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }

                    if ($imageId) {
                        $project->images()->where('id', $imageId)->delete();
                    }
                }
            }



            if ($request->hasFile('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $project, 'images/providers-projects', 'image');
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
                        $project->images(), // hasMany relation
                        'images/providers-projects',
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

                // حذف الكلمات القديمة المرتبطة بالخدمة فقط
                ProviderProjectTechnology::where('project_id', $project->id)->delete();

                foreach ($technologies_used as $technology_used) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($technology_used['id'])) {
                        ProviderProjectTechnology::create([
                            'project_id' => $project->id,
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
                ProviderProjectKeyword::where('project_id', $project->id)->delete();

                foreach ($keywords as $keywordData) {
                    // نتأكد من أن الكلمة موجودة
                    if (!empty($keywordData['keyword'])) {
                        ProviderProjectKeyword::create([
                            'project_id' => $project->id,
                            'keyword' => $keywordData['keyword'],
                        ]);
                    }
                }
            }

            $finalData = $project->load([
                'category:id,title_en,title_ar,image',
                'provider:id,name,image',
                'images',
                'keywords:id,project_id,keyword',
                'technologies'
            ]);

            return $this->successResponse($finalData, 200);
        } catch (\Exception $e) {
            // Return a server error response in case of exceptions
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
                'project_id' => 'required|exists:provider_projects,id'
            ]);


            $projectId = $request->project_id;

            // Find project or fail
            $project = ProviderProject::findOrFail($projectId);

            // ===== 1. Delete main image =====
            if ($project->image) {
                $filename = basename(parse_url($project->image, PHP_URL_PATH));
                $filePath = public_path('images/providers-projects/' . $filename);

                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }

            // ===== 2. Delete related images from DB and filesystem =====
            foreach ($project->images as $image) {
                if ($image->image) {
                    $filename = basename(parse_url($image->image, PHP_URL_PATH));
                    $filePath = public_path('images/providers-projects/' . $filename);

                    if (File::exists($filePath)) {
                        File::delete($filePath);
                    }
                }

                // Delete image record from DB
                $image->delete();
            }

            // ===== 3. Delete related technologies (pivot table or custom model) =====
            $project->keywords()->delete();

            // ===== 4. Delete related keywords =====
            ProviderProjectTechnology::where('project_id', $project->id)->delete();

            // ===== 5. Delete the project itself =====
            $project->delete();

            return $this->successResponse(['message' => 'Project deleted successfully.'], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
