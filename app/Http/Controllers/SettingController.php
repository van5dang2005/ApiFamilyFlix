<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    // ----------------------------------------------------------------
    // Lấy thông tin storage + setting của user
    // GET /api/settings
    // ----------------------------------------------------------------
    public function index(): JsonResponse
    {
        $user    = Auth::user();
        $setting = UserSetting::firstOrCreate(
            ['user_id' => $user->id],
            ['download_quality' => 'standard']
        );

        // Tính dung lượng folder của user
        $userId    = $user->id;
        $files     = Storage::disk('public')->allFiles("{$userId}");
        $usedBytes = 0;

        foreach ($files as $file) {
            $usedBytes += Storage::disk('public')->size($file);
        }

        return response()->json([
            'storage' => [
                'used'  => $usedBytes,
                'quota' => 10 * 1024 * 1024 * 1024, // 10GB (tuỳ chỉnh)
            ],
            'download_quality' => $setting->download_quality,
            'profile' => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'avatar' => $user->avatar_url ?? null,
                'isKids' => $user->is_kids,
            ],
            'app_version' => config('app.version', '1.2.0'),
        ]);
    }

    // ----------------------------------------------------------------
    // Cập nhật chất lượng tải về
    // PATCH /api/settings/quality
    // ----------------------------------------------------------------
    public function updateQuality(Request $request): JsonResponse
    {
        $request->validate([
            'download_quality' => 'required|in:standard,high,ultra',
        ]);

        $setting = UserSetting::firstOrCreate(['user_id' => Auth::id()]);
        $setting->update(['download_quality' => $request->download_quality]);

        return response()->json([
            'message'          => 'Đã cập nhật chất lượng tải về.',
            'download_quality' => $setting->download_quality,
        ]);
    }

    // ----------------------------------------------------------------
    // Danh sách nội dung đã tải (offline content)
    // GET /api/settings/offline
    // ----------------------------------------------------------------
    public function offlineContent(): JsonResponse
    {
        $content = Content::where('user_id', Auth::id())
            ->where('is_downloaded', true)
            ->get()
            ->map(fn($item) => [
                'id'           => $item->id,
                'title'        => $item->title,
                'type'         => $item->type,
                'thumbnailUrl' => Storage::url($item->thumbnail_path),
                'size'         => $this->getContentSize($item),
            ]);

        return response()->json($content);
    }

    // ----------------------------------------------------------------
    // Xóa 1 nội dung đã tải
    // DELETE /api/settings/offline/{id}
    // ----------------------------------------------------------------
    public function removeOfflineContent(string $id): JsonResponse
    {
        $content = Content::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $content->update(['is_downloaded' => false]);

        return response()->json(['message' => 'Đã xóa nội dung khỏi bộ nhớ.']);
    }

    // ----------------------------------------------------------------
    // Xóa toàn bộ nội dung đã tải
    // DELETE /api/settings/offline
    // ----------------------------------------------------------------
    public function clearAllOffline(): JsonResponse
    {
        Content::where('user_id', Auth::id())
            ->where('is_downloaded', true)
            ->update(['is_downloaded' => false]);

        return response()->json(['message' => 'Đã xóa toàn bộ nội dung ngoại tuyến.']);
    }

    // ----------------------------------------------------------------
    // Helper — tính dung lượng 1 content item
    // ----------------------------------------------------------------
    private function getContentSize(Content $item): int
    {
        $size = 0;

        if ($item->thumbnail_path && Storage::disk('public')->exists($item->thumbnail_path)) {
            $size += Storage::disk('public')->size($item->thumbnail_path);
        }

        if ($item->media_path && Storage::disk('public')->exists($item->media_path)) {
            $size += Storage::disk('public')->size($item->media_path);
        }

        foreach ($item->album_photos ?? [] as $photo) {
            if (Storage::disk('public')->exists($photo)) {
                $size += Storage::disk('public')->size($photo);
            }
        }

        return $size;
    }
}