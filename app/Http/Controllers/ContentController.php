<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\UserContentInteraction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    // ----------------------------------------------------------------
    // Chi tiết 1 content + trạng thái (liked, inList, isDownloaded)
    // GET /api/contents/{id}
    // ----------------------------------------------------------------
    public function show(string $id): JsonResponse
    {
        $content     = Content::findOrFail($id);
        $userId      = Auth::id();
        $interaction = $this->getInteraction($userId, $id);

        return response()->json([
            'id'           => $content->id,
            'title'        => $content->title,
            'description'  => $content->description,
            'category'     => $content->category,
            'type'         => $content->type,
            'isKids'       => $content->is_kids,
            'thumbnailUrl' => url(Storage::url($content->thumbnail_path)),
            'mediaUrl'     => $content->media_path ?: null,
            'albumPhotos'  => collect($content->album_photos ?? [])
                ->map(fn($p) => url(Storage::url($p)))
                ->toArray(),
            'duration'     => $content->duration,
            'createdAt'    => $content->created_at->toISOString(),

            // Trạng thái của user với content này
            'isInList'     => (bool) $interaction?->in_list,
            'isLiked'      => (bool) $interaction?->is_liked,
            'isDownloaded' => (bool) $interaction?->is_downloaded,
        ]);
    }

    // ----------------------------------------------------------------
    // Danh sách tất cả content (Home page)
    // GET /api/contents
    // ----------------------------------------------------------------
    public function index(Request $request): JsonResponse
    {
        $userId = Auth::id();

        $contents = Content::query()
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->type,     fn($q) => $q->where('type', $request->type))
            ->when($request->is_kids !== null, fn($q) => $q->where('is_kids', $request->boolean('is_kids')))
            ->latest()
            ->get()
            ->map(fn($item) => [
                'id'           => $item->id,
                'title'        => $item->title,
                'description'  => $item->description,
                'category'     => $item->category,
                'type'         => $item->type,
                'isKids'       => $item->is_kids,
                'thumbnailUrl' => url(Storage::url($item->thumbnail_path)),
                'duration'     => $item->duration,
                'createdAt'    => $item->created_at->toISOString(),
            ]);

        return response()->json($contents);
    }

    // ----------------------------------------------------------------
    // Toggle My List
    // POST /api/contents/{id}/list
    // ----------------------------------------------------------------
    public function toggleList(string $id): JsonResponse
    {
        Content::findOrFail($id);

        $interaction = $this->getOrCreateInteraction(Auth::id(), $id);
        $interaction->update(['in_list' => !$interaction->in_list]);

        return response()->json([
            'isInList' => (bool) $interaction->in_list,
            'message'  => $interaction->in_list
                ? 'Đã thêm vào danh sách.'
                : 'Đã xóa khỏi danh sách.',
        ]);
    }

    // ----------------------------------------------------------------
    // Toggle Like
    // POST /api/contents/{id}/like
    // ----------------------------------------------------------------
    public function toggleLike(string $id): JsonResponse
    {
        Content::findOrFail($id);

        $interaction = $this->getOrCreateInteraction(Auth::id(), $id);
        $interaction->update(['is_liked' => !$interaction->is_liked]);

        return response()->json([
            'isLiked' => (bool) $interaction->is_liked,
            'message' => $interaction->is_liked
                ? 'Đã thích nội dung.'
                : 'Đã bỏ thích.',
        ]);
    }

    // ----------------------------------------------------------------
    // Download content (đánh dấu is_downloaded = true)
    // POST /api/contents/{id}/download
    // ----------------------------------------------------------------
    public function download(string $id): JsonResponse
    {
        $content     = Content::findOrFail($id);
        $interaction = $this->getOrCreateInteraction(Auth::id(), $id);

        if ($interaction->is_downloaded) {
            return response()->json([
                'message'      => 'Nội dung đã được tải trước đó.',
                'isDownloaded' => true,
            ]);
        }

        $interaction->update(['is_downloaded' => true]);

        // Trả về URL để client tự tải
        return response()->json([
            'isDownloaded' => true,
            'message'      => 'Đã đánh dấu tải về thành công.',
            'mediaUrl'     => $content->media_path
                ? url(Storage::url($content->media_path))
                : null,
            'albumPhotos'  => collect($content->album_photos ?? [])
                ->map(fn($p) => url(Storage::url($p)))
                ->toArray(),
        ]);
    }

    // ----------------------------------------------------------------
    // My List của user hiện tại
    // GET /api/contents/my-list
    // ----------------------------------------------------------------
    public function myList(): JsonResponse
    {
        $userId = Auth::id();

        $contentIds = UserContentInteraction::where('user_id', $userId)
            ->where('in_list', true)
            ->pluck('content_id');

        $contents = Content::whereIn('id', $contentIds)
            ->get()
            ->map(fn($item) => [
                'id'           => $item->id,
                'title'        => $item->title,
                'type'         => $item->type,
                'isKids'       => $item->is_kids,
                'thumbnailUrl' => url(Storage::url($item->thumbnail_path)),
                'duration'     => $item->duration,
            ]);

        return response()->json($contents);
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------
    private function getInteraction(int $userId, string $contentId): ?UserContentInteraction
    {
        return UserContentInteraction::where('user_id', $userId)
            ->where('content_id', $contentId)
            ->first();
    }

    private function getOrCreateInteraction(int $userId, string $contentId): UserContentInteraction
    {
        return UserContentInteraction::firstOrCreate([
            'user_id'    => $userId,
            'content_id' => $contentId,
        ]);
    }
}