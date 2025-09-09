<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\ProviderSkill;
use Illuminate\Http\Request;

class ProviderSkillController extends Controller
{

    public function store(StoreSkillRequest $request)
    {
        try {
            $skill = ProviderSkill::create($request->validated());
            return response()->json($skill, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function destroy($id)
    {
        try {
            $skill = ProviderSkill::findOrFail($id);
            $skill->delete();
            return response()->json(['message' => 'Skill deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
