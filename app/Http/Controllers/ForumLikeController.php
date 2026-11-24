<?php

namespace App\Http\Controllers;

use App\Models\ForumLike;
use App\Models\ForumPost;
use Illuminate\Http\Request;

class ForumLikeController extends Controller
{
    public function toggle(Request $request, ForumPost $post)
    {
        abort_unless(
            $post->status === 'published',
            404
        );

        $userId = $request->user()->id;

        $existingLike = ForumLike::query()
            ->where('forum_post_id', $post->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingLike) {
            $existingLike->delete();

            return back()->with(
                'success',
                'Like berhasil dibatalkan.'
            );
        }

        ForumLike::firstOrCreate([
            'forum_post_id' => $post->id,
            'user_id' => $userId,
        ]);

        return back()->with(
            'success',
            'Postingan berhasil disukai.'
        );
    }
}
