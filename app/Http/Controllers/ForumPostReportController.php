<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumPostReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ForumPostReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | USER MELAPORKAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        ForumPost $post
    ) {
        /*
         * Hanya postingan yang masih published
         * yang bisa dilaporkan.
         */

        abort_unless(
            $post->status === 'published',
            404
        );

        /*
         * User tidak boleh melaporkan
         * postingannya sendiri.
         */

        if ((int) $post->user_id === (int) $request->user()->id) {
            throw ValidationException::withMessages([
                'report' => 'Kamu tidak bisa melaporkan postingan sendiri.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI ALASAN LAPORAN
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | CEGAH LAPORAN GANDA
        |--------------------------------------------------------------------------
        |
        | Database juga mempunyai unique constraint
        | forum_post_id + user_id.
        |
        */

        $existingReport = ForumPostReport::query()
            ->where('forum_post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($existingReport) {
            return back()->with(
                'success',
                'Kamu sudah pernah melaporkan postingan ini.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN LAPORAN
        |--------------------------------------------------------------------------
        */

        ForumPostReport::firstOrCreate(
            [
                'forum_post_id' => $post->id,
                'user_id' => $request->user()->id,
            ],
            [
                'reason' => $data['reason'],
                'description' => $data['description'] ?? null,
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE HALAMAN SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Laporan postingan berhasil dikirim dan menunggu pemeriksaan Admin.'
        );
    }
}
