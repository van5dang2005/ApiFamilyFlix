<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ----------------------------------------------------------------
    // DASHBOARD
    // ----------------------------------------------------------------
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'total_content' => Content::count(),
            'total_users'   => User::count(),
            'storage_used'  => $this->getStorageUsed(),
            'status'        => 'healthy',
        ]);
    }

    // ----------------------------------------------------------------
    // CONTENT — danh sách
    // ----------------------------------------------------------------
    public function indexContent(): JsonResponse
    {
        $content = Content::latest()->get()->map(fn($item) => [
            'id'           => $item->id,
            'title'        => $item->title,
            'description'  => $item->description,
            'category'     => $item->category,
            'type'         => $item->type,
            'isKids'       => $item->is_kids,
            'uploadedBy'   => $item->user_id,
            'thumbnailUrl' => url(Storage::url($item->thumbnail_path)),
            'mediaUrl'     => $item->media_path ?: null,
            'albumPhotos'  => collect($item->album_photos ?? [])
                                ->map(fn($p) => url(Storage::url($p)))
                                ->toArray(),
            'createdAt'    => $item->created_at->toISOString(),
        ]);

        return response()->json($content);
    }

    // ----------------------------------------------------------------
    // CONTENT — upload, folder theo user_id
    //
    // Cấu trúc thư mục:
    //   storage/app/public/{user_id}/thumbnails/{file}
    //   storage/app/public/{user_id}/albums/{uuid}/{file}
    // ----------------------------------------------------------------
    public function storeContent(Request $request): JsonResponse
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'category'       => 'required|string|max:100',
            'type'           => 'required|in:video,album',
            'is_kids'        => 'boolean',
            'thumbnail'      => 'required|image|max:5120',
            'media_url'          => 'required_if:type,video|url',
            'album_photos'   => 'required_if:type,album|array|min:1',
            'album_photos.*' => 'image|max:10240',
        ]);

        $userId = Auth::id();

        // --- Thumbnail ---
        $thumbnailPath = $request->file('thumbnail')->store(
            "{$userId}/thumbnails",
            'public'
        );

        // --- Video (URL) hoặc Album ---
        $mediaPath   = null;
        $albumPhotos = [];

        if ($request->type === 'video') {

            $mediaPath = $request->input('media_url');

        } else {

            $albumId = Str::uuid();

            foreach ($request->file('album_photos') as $photo) {
                $albumPhotos[] = $photo->store(
                    "{$userId}/albums/{$albumId}",
                    'public'
                );
            }
        }

        $content = Content::create([
            'user_id'        => $userId,
            'title'          => $request->title,
            'description'    => $request->description,
            'category'       => $request->category,
            'type'           => $request->type,
            'is_kids'        => $request->boolean('is_kids'),
            'thumbnail_path' => $thumbnailPath,
            'media_path'     => $mediaPath,
            'album_photos'   => $albumPhotos,
        ]);

        return response()->json([
            'message' => 'Đã đăng nội dung thành công.',
            'id'      => $content->id,
            'folder'  => "{$userId}/",
        ], 201);
    }

    // ----------------------------------------------------------------
    // CONTENT — xóa (kèm file vật lý, không xóa media vì là URL ngoài)
    // ----------------------------------------------------------------
    public function destroyContent(string $id): JsonResponse
    {
        $content = Content::findOrFail($id);

        Storage::disk('public')->delete($content->thumbnail_path);

        foreach ($content->album_photos ?? [] as $photo) {
            Storage::disk('public')->delete($photo);
        }

        // Xóa folder album nếu đã trống
        if ($content->type === 'album' && !empty($content->album_photos)) {
            $albumFolder = dirname($content->album_photos[0]);
            $remaining   = Storage::disk('public')->files($albumFolder);
            if (empty($remaining)) {
                Storage::disk('public')->deleteDirectory($albumFolder);
            }
        }

        $content->delete();

        return response()->json(['message' => 'Đã xóa nội dung.']);
    }

    // ----------------------------------------------------------------
    // USERS — danh sách
    // ----------------------------------------------------------------
    public function indexUsers(): JsonResponse
    {
        $users = User::with('roles')->get()->map(fn($user) => [
            'id'     => $user->id,
            'name'   => $user->name,
            'email'  => $user->email,
            'avatar' => $user->avatar_url ?? asset('images/default-avatar.png'),
            'role'   => $user->getRoleNames()->first() ?? 'member',
            'isKids' => $user->is_kids,
        ]);

        return response()->json($users);
    }

    // ----------------------------------------------------------------
    // USERS — đổi role
    // ----------------------------------------------------------------
    public function updateUserRole(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'role' => 'required|in:admin,member',
        ]);

        $user = User::findOrFail($id);
        $user->syncRoles([$request->role]);

        return response()->json(['message' => "Đã cập nhật vai trò thành {$request->role}."]);
    }

    // ----------------------------------------------------------------
    // Helper — tổng dung lượng storage
    // ----------------------------------------------------------------
    private function getStorageUsed(): string
    {
        $bytes = 0;

        foreach (Storage::disk('public')->allFiles() as $file) {
            $bytes += Storage::disk('public')->size($file);
        }

        return round($bytes / 1024 / 1024, 2) . ' MB';
    }
}