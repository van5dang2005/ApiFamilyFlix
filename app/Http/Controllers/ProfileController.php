<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;

class ProfileController extends Controller
{
    // Lấy danh sách tất cả profile
    public function index()
    {
        return response()->json(Profile::all());
    }

    // Lấy chi tiết 1 profile
    public function show($id)
    {
        $profile = Profile::find($id);
        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }
        return response()->json($profile);
    }

    // Tạo mới profile
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'avatar' => 'required|string',
            'isKids' => 'nullable|boolean',
        ]);
        $validated['isKids'] = $request->boolean('isKids', false);
        
        $profile = Profile::create($validated);
        return response()->json($profile, 201);
    }

    // Cập nhật profile
    public function update(Request $request, $id)
    {
        $profile = Profile::find($id);
        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }
        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'avatar' => 'sometimes|required|string',
            'isKids' => 'sometimes|nullable|boolean',
        ]);
        $validated['isKids'] = $request->boolean('isKids', false);
        $profile->update($validated);
        return response()->json($profile);
    }

    // Xóa profile
    public function destroy($id)
    {
        $profile = Profile::find($id);
        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }
        $profile->delete();
        return response()->json(['message' => 'Profile deleted']);
    }
}