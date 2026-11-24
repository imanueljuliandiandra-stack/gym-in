<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ForumPostController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER: KOMENTAR YANG BOLEH DITAMPILKAN
    |--------------------------------------------------------------------------
    |
    | Komentar dianggap terlihat jika:
    |
    | 1. Status komentar published.
    |
    | 2. Komentar merupakan komentar utama.
    |    ATAU
    |    Merupakan balasan dengan induk yang
    |    masih published.
    |
    | Dengan ini, balasan dari thread tersembunyi
    | tidak ikut dihitung.
    |
    */

    private function visibleComments($query): void
    {
        $query
            ->where('status', 'published')
            ->where(function ($threadQuery) {

                $threadQuery
                    ->whereNull('parent_id')

                    ->orWhereHas(
                        'parent',
                        function ($parentQuery) {

                            $parentQuery
                                ->where('status', 'published')
                                ->whereNull('parent_id');

                        }
                    );

            });
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN UTAMA FORUM
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $posts = ForumPost::query()
            ->where('status', 'published')
            ->with('user')
            ->withCount([
                'likes',

                'comments as comments_count' => function ($query) {
                    $this->visibleComments($query);
                },
            ])
            ->withExists([
                'likes as liked_by_me' => function ($query) use ($request) {

                    $query->where(
                        'user_id',
                        $request->user()->id
                    );

                },
            ])
            ->latest()
            ->paginate(10);

        return view(
            'forum.index',
            compact('posts')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL POSTINGAN DAN THREAD KOMENTAR
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        ForumPost $post
    ) {
        // Postingan tersembunyi tidak dapat dibuka User.
        abort_unless(
            $post->status === 'published',
            404
        );

        $post->load('user');

        /*
         * Hitung hanya komentar dan balasan
         * yang benar-benar terlihat.
         */
        $post->loadCount([
            'likes',

            'comments as comments_count' => function ($query) {
                $this->visibleComments($query);
            },
        ]);

        $post->loadExists([
            'likes as liked_by_me' => function ($query) use ($request) {

                $query->where(
                    'user_id',
                    $request->user()->id
                );

            },
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL KOMENTAR UTAMA YANG AKTIF
        |--------------------------------------------------------------------------
        |
        | Komentar utama hidden tidak diambil.
        |
        | Otomatis seluruh balasannya juga tidak
        | ditampilkan, karena balasan dimuat
        | melalui relasi komentar utama.
        |
        */

        $comments = $post->comments()
            ->whereNull('parent_id')
            ->where('status', 'published')
            ->with([
                'user',

                'replies' => function ($query) {

                    $query
                        ->where('status', 'published')
                        ->with('user')
                        ->orderBy('created_at')
                        ->orderBy('id');

                },
            ])
            ->withCount([
                'replies as replies_count' => function ($query) {

                    $query->where(
                        'status',
                        'published'
                    );

                },
            ])
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(20);

        return view(
            'forum.show',
            compact(
                'post',
                'comments'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | BUAT POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $content = trim(
            $data['content'] ?? ''
        );

        if (
            $content === ''
            && !$request->hasFile('image')
        ) {
            throw ValidationException::withMessages([
                'content' => 'Tuliskan sesuatu atau pilih gambar.',
            ]);
        }

        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request
                ->file('image')
                ->store(
                    'forum/posts',
                    'public'
                );

        }

        try {

            ForumPost::create([
                'user_id' => $request->user()->id,

                'content' => $content !== ''
                    ? $content
                    : null,

                'image_path' => $imagePath,

                'status' => 'published',
            ]);

        } catch (\Throwable $exception) {

            if ($imagePath !== null) {

                Storage::disk('public')->delete(
                    $imagePath
                );

            }

            throw $exception;
        }

        return redirect()
            ->route('forum.index')
            ->with(
                'success',
                'Postingan berhasil dibagikan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS POSTINGAN MILIK SENDIRI
    |--------------------------------------------------------------------------
    |
    | Aturan penghapusan postingan tetap seperti
    | sebelumnya. Perubahan Opsi B hanya berlaku
    | untuk komentar utama dan balasannya.
    |
    */

    public function destroy(
        Request $request,
        ForumPost $post
    ) {
        abort_unless(
            (int) $post->user_id
            === (int) $request->user()->id,
            403,
            'Kamu tidak boleh menghapus postingan pengguna lain.'
        );

        $imagePath = $post->image_path;

        $post->delete();

        if ($imagePath) {

            Storage::disk('public')->delete(
                $imagePath
            );

        }

        return redirect()
            ->route('forum.index')
            ->with(
                'success',
                'Postingan berhasil dihapus.'
            );
    }
}
