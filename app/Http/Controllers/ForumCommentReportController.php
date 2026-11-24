<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumCommentReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ForumCommentReportController extends Controller
{
    public function store(
        Request $request,
        ForumComment $comment
    ) {
        abort_unless(
            $comment->status === 'published' &&
            $comment->post &&
            $comment->post->status === 'published',
            404
        );

        if ($comment->user_id === $request->user()->id) {
            throw ValidationException::withMessages([
                'report' => 'Kamu tidak bisa melaporkan komentar sendiri.',
            ]);
        }

        $data = $request->validate([
            'reason' => [
                'required',
                Rule::in([
                    'spam',
                    'harassment',
                    'inappropriate',
                    'other',
                ]),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $existingReport = ForumCommentReport::query()
            ->where('forum_comment_id', $comment->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($existingReport) {
            return back()->with(
                'success',
                'Kamu sudah pernah melaporkan komentar ini.'
            );
        }

        ForumCommentReport::create([
            'forum_comment_id' => $comment->id,
            'user_id' => $request->user()->id,
            'reason' => $data['reason'],
            'description' => $data['description'] ?? null,
            'status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        return back()->with(
            'success',
            'Laporan berhasil dikirim dan menunggu pemeriksaan Admin.'
        );
    }
}
