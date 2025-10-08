<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use App\Helpers\TextNormalizer;
use App\Models\Tag;

class ArticleController extends Controller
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
            $articles = Article::orderBy('created_at', 'desc')
                ->with(['author:id,name,image', 'category', 'interactions:id,article_id,totalReactions'])
                ->withCount('comments')
                ->paginate(20);

            if ($articles->total() === 0) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function topTenArticlesByViews()
    {
        try {
            $articles = Article::whereNotNull('views')
                ->orderByDesc('views')
                ->with(['author:id,name,image', 'category'])
                ->limit(10)
                ->get();

            if ($articles->isEmpty()) {
                return $this->noContentResponse();
            }

            return $this->successResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getArticlesByStatus($status)
    {
        try {
            $articles = Article::where('status', $status)
                ->orderByDesc('created_at')
                ->with(['author:id,name,image', 'category'])
                ->paginate(20);

            if ($articles->total() === 0) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }





    public function getPublishedArticles(Request $request)
    {
        try {
            $searchContent = $request->get('search_content');
            $limit = $request->get('limit');
            if ($searchContent) {
                $searchTerm = TextNormalizer::normalizeArabic($request->get('search_content'));

                $normalizedTitle_ar = TextNormalizer::sqlNormalizeColumn('title_ar');
                $normalizedTitle_en = TextNormalizer::sqlNormalizeColumn('title_en');
                $normalizedContent_ar = TextNormalizer::sqlNormalizeColumn('content_ar');
                $normalizedContent_en = TextNormalizer::sqlNormalizeColumn('content_en');

                $articles = Article::query()
                    ->where('status', 'published')
                    ->where(function ($query) use (
                        $searchTerm,
                        $normalizedTitle_ar,
                        $normalizedTitle_en,
                        $normalizedContent_ar,
                        $normalizedContent_en
                    ) {
                        $query->whereRaw("$normalizedTitle_ar LIKE ?", ["%$searchTerm%"])
                            ->orWhereRaw("$normalizedTitle_en LIKE ?", ["%$searchTerm%"])
                            ->orWhereRaw("$normalizedContent_ar LIKE ?", ["%$searchTerm%"])
                            ->orWhereRaw("$normalizedContent_en LIKE ?", ["%$searchTerm%"]);
                    })
                    ->with([
                        'author:id,name,image',
                        'category:id,title_en,title_ar',
                        'interactions:id,article_id,totalReactions',
                    ])
                    ->withCount('comments')
                    ->orderByDesc('created_at')
                    ->paginate(20);

                return $this->paginationResponse($articles, 200);
            }

            // ✅ في حالة عدم وجود بحث، استخدم Eloquent عادي
            $articles = Article::where('status', 'published')
                ->with([
                    'author:id,name,image',
                    'category:id,title_en,title_ar',
                    'interactions:id,article_id,totalReactions',
                ])
                ->withCount('comments')
                ->orderByDesc('views')
                ->paginate($limit, 20);

            return $this->paginationResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    public function getArticlesByCategory(Request $request)
    {
        try {

            $request->validate([
                'category_id' => 'required|exists:article_categories,id'
            ]);

            $articles = Article::where('status', 'published')
                ->with([
                    'author:id,name,image',
                    'category:id,title_en,title_ar',
                    'interactions:id,article_id,totalReactions',
                ])
                ->withCount('comments')
                ->where('category_id', $request->category_id)
                ->paginate(12);

            if ($articles->total() === 0) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getArticlesByTag(Request $request)
    {
        try {

            $request->validate([
                'tag_id' => 'required|exists:article_categories,id'
            ]);

            $tagId = $request->tag_id;

            $tag = Tag::find($tagId);

            $articles = $tag->articles()
                ->where('status', 'published')
                ->with([
                    'author:id,name,image',
                    'category:id,title_en,title_ar',
                    'interactions:id,article_id,totalReactions',
                ])
                ->paginate(12);


            if ($articles->total() === 0) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }







    public function getArticlesBySearch(Request $request)
    {
        try {
            // ✅ Validate user input
            $validated = $request->validate([
                'search_content' => 'required|string|min:2'
            ]);

            // ✅ Normalize the Arabic text to improve search accuracy
            $normalizedSearch = TextNormalizer::normalizeArabic($validated['search_content']);

            // ✅ Search only in published articles with flexible matching
            $articles = Article::query()
                ->where(function ($query) use ($normalizedSearch) {
                    $query->whereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(title_ar, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و')) LIKE ?", ["%$normalizedSearch%"])
                        ->orWhereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(content_ar, 'ة', 'ه'), 'ى', 'ي'), 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ؤ', 'و')) LIKE ?", ["%$normalizedSearch%"])
                        ->orWhere('title_en', 'like', "%$normalizedSearch%")
                        ->orWhere('content_en', 'like', "%$normalizedSearch%");
                })
                ->where('status', 'published')
                ->orderByDesc('views')
                ->with([
                    'author:id,name,image',
                    'category:id,title_en,title_ar',
                ])
                ->paginate(20);

            if ($articles->total() === 0) {
                return $this->noContentResponse();
            }

            return $this->paginationResponse($articles, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request)
    {
        try {
            $data = $request->validated();
            $article = new Article();
            // إنشاء المقال باستثناء الصورة والوسوم
            $article = Article::create(Arr::except($data, ['image', 'tags']));
            if ($request->has('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $article, 'images/articles', 'image');
            }
            if ($request->filled('tags')) {
                $article->tags()->sync($data['tags']); // أو attach إذا لم تكن تعديلًا
            }
            $article->refresh();
            return $this->successResponse($article, 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $article = Article::with('category:id,title_en,title_ar,image')->findOrFail($id);
        return $this->successResponse($article, 200);
        try {
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function publicArticle($id)
    {
        $article = Article::where('status', 'published')->with('category:id,title_en,title_ar,image', 'tags', 'author:id,name,image,email')->findOrFail($id);
        return $this->successResponse($article, 200);
        try {
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateArticleRequest $request)
    {
        try {
            $data = $request->validated();

            $article = Article::findOrFail($id);

            // تحديث البيانات باستثناء الصورة والوسوم
            $article->update(Arr::except($data, ['image', 'tags']));

            // تحديث الصورة إذا تم إرسالها
            if ($request->has('image')) {
                $this->imageservice->ImageUploaderwithvariable($request, $article, 'images/articles', 'image');
            }

            // تحديث الوسوم (إزالة القديمة وربط الجديدة)
            if ($request->filled('tags')) {
                $article->tags()->sync($data['tags']);
            }

            $article->refresh();

            return $this->successResponse($article, 200);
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
            $article = Article::findOrFail($id);
            if ($article->image) {
                $this->imageservice->deleteOldImage($article, 'images/articles');
            }
            $article->delete();
            return $this->successResponse(['message' => 'تم حذف المقال بنجاح', 'title' => $article->title_en], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
