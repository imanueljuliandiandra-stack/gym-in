<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ForumCommentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MEMBUAT KOMENTAR ATAU BALASAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, ForumPost $post)
    {
        // Hanya postingan aktif yang boleh dikomentari.
        abort_unless(
            $post->status === 'published',
            404
        );

        $data = $request->validate([
            'content' => [
                'required',
                'string',
                'max:2000',
            ],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:forum_comments,id',
            ],
        ]);

        $content = trim($data['content']);

        if ($content === '') {
            throw ValidationException::withMessages([
                'content' => 'Komentar tidak boleh kosong.',
            ]);
        }

        $parentId = null;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI BALASAN
        |--------------------------------------------------------------------------
        */

        if (!empty($data['parent_id'])) {

            $parent = ForumComment::query()
                ->findOrFail($data['parent_id']);

            // Harus berasal dari postingan yang sama.
            if (
                (int) $parent->forum_post_id
                !== (int) $post->id
            ) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Komentar tidak berasal dari postingan ini.',
                ]);
            }

            // Komentar yang disembunyikan tidak boleh dibalas.
            if ($parent->status !== 'published') {
                throw ValidationException::withMessages([
                    'parent_id' => 'Komentar ini tidak dapat dibalas.',
                ]);
            }

            /*
             * Jika pengguna membalas sebuah balasan,
             * simpan tetap di bawah komentar utama.
             */
            if ($parent->parent_id !== null) {

                $root = ForumComment::query()
                    ->findOrFail($parent->parent_id);

                // Komentar utama harus masih aktif.
                if (
                    (int) $root->forum_post_id
                    !== (int) $post->id
                    || $root->status !== 'published'
                    || $root->parent_id !== null
                ) {
                    throw ValidationException::withMessages([
                        'parent_id' => 'Komentar induk tidak tersedia.',
                    ]);
                }

                $parentId = $root->id;

            } else {

                $parentId = $parent->id;

            }
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN KOMENTAR
        |--------------------------------------------------------------------------
        */

        ForumComment::create([
            'forum_post_id' => $post->id,
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'content' => $content,
            'status' => 'published',
        ]);

        return back()->with(
            'success',
            $parentId !== null
                ? 'Balasan berhasil dikirim.'
                : 'Komentar berhasil dikirim.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS KOMENTAR ATAU BALASAN MILIK SENDIRI
    |--------------------------------------------------------------------------
    |
    | ATURAN GYM IN - OPSI B:
    |
    | Tidak menghapus baris komentar secara permanen.
    | Status diubah menjadi hidden.
    |
    | Jika komentar utama disembunyikan:
    | - Komentar utama tidak tampil.
    | - Seluruh balasannya juga tidak tampil.
    | - Data balasan tetap tersimpan.
    | - parent_id tidak berubah.
    |
    | Jika balasan disembunyikan:
    | - Hanya balasan tersebut yang tidak tampil.
    | - Komentar utama tetap tampil.
    |
    */

    public function destroy(
        Request $request,
        ForumComment $comment
    ) {
        abort_unless(
            (int) $comment->user_id
            === (int) $request->user()->id,
            403,
            'Kamu tidak boleh menghapus komentar pengguna lain.'
        );

        // Konten yang sudah tersembunyi tidak diproses ulang.
        if ($comment->status === 'hidden') {
            return back()->with(
                'success',
                'Komentar tersebut sudah tidak ditampilkan.'
            );
        }

        /*
         * PENTING:
         *
         * Jangan menggunakan $comment->delete().
         *
         * Karena foreign key parent_id memakai
         * nullOnDelete(), menghapus komentar utama
         * akan melepaskan balasannya dari thread.
         */

        $comment->update([
            'status' => 'hidden',
        ]);

        $isReply = $comment->parent_id !== null;

        return back()->with(
            'success',
            $isReply
                ? 'Balasan berhasil dihapus dari tampilan.'
                : 'Komentar dan seluruh thread balasannya berhasil disembunyikan.'
        );
    }
}
