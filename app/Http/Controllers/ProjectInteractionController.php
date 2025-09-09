<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponse;
use App\Models\ProjectInteraction;
use App\Models\ProviderProject;
use Illuminate\Http\Request;

class ProjectInteractionController extends Controller
{

    use ApiResponse;


    public function checkInteraction(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'project_id' => 'required|exists:provider_projects,id',
            ]);

            $user_id = $request->user_id;
            $project_id = $request->project_id;

            $hasLiked = ProjectInteraction::where('user_id', $user_id)
                ->where('project_id', $project_id)
                ->where('type', 'like')
                ->exists();

            $hasViewed = ProjectInteraction::where('user_id', $user_id)
                ->where('project_id', $project_id)
                ->where('type', 'view')
                ->exists();

            return $this->successResponse([
                'liked' => $hasLiked,
                'viewed' => $hasViewed,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $request->validate([
                'user_id' => 'required|exists:users,id',
                'project_id' => 'required|exists:provider_projects,id',
                'type' => 'required|in:view,like',
            ]);

            $is_exists = ProjectInteraction::where('user_id', $request->user_id)
                ->where('project_id', $request->project_id)
                ->where('type', $request->type)
                ->first();

            if ($is_exists) {
                return $this->errorResponse('User has already interacted with this project.', 409);
            }

            $interaction = ProjectInteraction::create([
                'user_id' => $request->user_id,
                'project_id' => $request->project_id,
                'type' => $request->type,
            ]);

            $project = ProviderProject::where('id', $request->project_id)->first();

            if ($request->type == 'like') {
                $project->likes_number += 1;
            } else {
                $project->views_number += 1;
            }

            $project->save();

            return $this->successResponse([
                'likes_number' => $project->likes_number,
                'views_number' => $project->views_number
            ], 200);
        } catch (\Exception $e) {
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
                'user_id' => 'required|exists:users,id',
                'project_id' => 'required|exists:provider_projects,id',
                'type' => 'required|in:view,like',
            ]);
            $user_id = $request->user_id;

            $interaction = ProjectInteraction::where('user_id', $user_id)
                ->where('project_id', $request->project_id)
                ->where('type', $request->type)
                ->first();

            if (!$interaction) {
                return $this->errorResponse('Interaction not found.', 404);
            }

            // حذف التفاعل
            $interaction->delete();

            // تقليل العداد في جدول المشاريع
            $project = ProviderProject::findOrFail($request->project_id);
            if ($request->type === 'like' && $project->likes_number > 0) {
                $project->likes_number -= 1;
            } elseif ($request->type === 'view' && $project->views_number > 0) {
                $project->views_number -= 1;
            }

            $project->save();

            return $this->successResponse([
                'likes_number' => $project->likes_number,
                'views_number' => $project->views_number,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
