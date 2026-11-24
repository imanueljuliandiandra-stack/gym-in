<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumCommentReport;
use App\Models\ForumPost;
use App\Models\ForumPostReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForumModerationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. KELOLA SELURUH KOMENTAR DAN BALASAN
    |--------------------------------------------------------------------------
    |
    | Admin dapat melihat semua komentar tanpa laporan.
    |
    | Fitur:
    | - Pencarian isi komentar dan nama pengguna
    | - Filter status
    | - Filter komentar utama / balasan
    | - Statistik
    | - Pagination
    |
    */

    public function comments(Request $request)
    {
        $status = $request->query('status', 'all');
        $type = $request->query('type', 'all');
        $search = trim((string) $request->query('search', ''));

        if (!in_array($status, [
            'all',
            'published',
            'hidden',
        ], true)) {
            $status = 'all';
        }

        if (!in_array($type, [
            'all',
            'main',
            'reply',
        ], true)) {
            $type = 'all';
        }

        // Batasi panjang pencarian.
        $search = mb_substr($search, 0, 100);

        $comments = ForumComment::query()
            ->with([
                'user:id,name',
                'post:id,user_id,content,status',
                'parent.user:id,name',
            ])
            ->withCount([
                'reports',
                'reports as pending_reports_count' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])

            // Filter status.
            ->when(
                $status !== 'all',
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )

            // Hanya komentar utama.
            ->when(
                $type === 'main',
                function ($query) {
                    $query->whereNull('parent_id');
                }
            )

            // Hanya balasan.
            ->when(
                $type === 'reply',
                function ($query) {
                    $query->whereNotNull('parent_id');
                }
            )

            // Pencarian.
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {

                        $subQuery
                            ->where('content', 'like', '%' . $search . '%')
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where(
                                    'name',
                                    'like',
                                    '%' . $search . '%'
                                );
                            });

                    });
                }
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK SELURUH KOMENTAR
        |--------------------------------------------------------------------------
        */

        $counts = [
            'all' => ForumComment::count(),

            'published' => ForumComment::query()
                ->where('status', 'published')
                ->count(),

            'hidden' => ForumComment::query()
                ->where('status', 'hidden')
                ->count(),

            'main' => ForumComment::query()
                ->whereNull('parent_id')
                ->count(),

            'reply' => ForumComment::query()
                ->whereNotNull('parent_id')
                ->count(),
        ];

        return view(
            'admin.forum.comments.index',
            compact(
                'comments',
                'counts',
                'status',
                'type',
                'search'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. SEMBUNYIKAN KOMENTAR LANGSUNG DARI ADMIN
    |--------------------------------------------------------------------------
    |
    | Tanpa perlu menunggu laporan User.
    |
    | Jika komentar utama disembunyikan:
    | - Komentar utama tidak tampil.
    | - Seluruh balasan tidak tampil di Forum User.
    | - Data balasan tidak dihapus.
    |
    | Jika balasan disembunyikan:
    | - Hanya balasan tersebut tidak tampil.
    |
    */

    public function hideComment(
        Request $request,
        ForumComment $comment
    ) {
        $changed = DB::transaction(function () use ($request, $comment) {

            $lockedComment = ForumComment::query()
                ->whereKey($comment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedComment->status === 'hidden') {
                return false;
            }

            $lockedComment->update([
                'status' => 'hidden',
            ]);

            /*
             * Jika sudah ada laporan pending untuk
             * komentar ini, selesaikan laporan tersebut.
             *
             * Laporan balasan lainnya tidak otomatis
             * ditutup ketika induknya disembunyikan.
             */

            $this->resolvePendingCommentReports(
                $lockedComment->id,
                $request->user()->id
            );

            return true;
        });

        $isReply = $comment->parent_id !== null;

        return back()->with(
            $changed ? 'success' : 'warning',
            $changed
                ? (
                    $isReply
                        ? 'Balasan berhasil disembunyikan.'
                        : 'Komentar utama berhasil disembunyikan. Seluruh thread balasannya tidak tampil di Forum User.'
                )
                : 'Komentar atau balasan tersebut sudah disembunyikan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. PULIHKAN KOMENTAR LANGSUNG DARI ADMIN
    |--------------------------------------------------------------------------
    |
    | Saat komentar utama dipulihkan:
    | - Komentar utama tampil kembali.
    | - Balasan berstatus published tampil kembali.
    | - Balasan berstatus hidden tetap tersembunyi.
    |
    | Balasan hanya boleh dipulihkan jika induk aktif.
    |
    */

    public function restoreComment(ForumComment $comment)
    {
        $result = DB::transaction(function () use ($comment) {

            $lockedComment = ForumComment::query()
                ->whereKey($comment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedComment->status === 'published') {
                return 'already_published';
            }

            /*
             * Jika yang dipulihkan adalah balasan,
             * pastikan komentar induknya aktif.
             */

            if ($lockedComment->parent_id !== null) {

                $parent = ForumComment::query()
                    ->whereKey($lockedComment->parent_id)
                    ->first();

                if (
                    !$parent ||
                    $parent->status !== 'published' ||
                    $parent->parent_id !== null
                ) {
                    return 'parent_hidden';
                }
            }

            $lockedComment->update([
                'status' => 'published',
            ]);

            return 'restored';
        });

        if ($result === 'parent_hidden') {
            return back()->with(
                'warning',
                'Balasan belum dapat dipulihkan. Pulihkan komentar induknya terlebih dahulu.'
            );
        }

        if ($result === 'already_published') {
            return back()->with(
                'warning',
                'Komentar atau balasan ini sudah aktif.'
            );
        }

        return back()->with(
            'success',
            $comment->parent_id !== null
                ? 'Balasan berhasil dipulihkan.'
                : 'Komentar utama berhasil dipulihkan. Balasan aktifnya dapat tampil kembali.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. DAFTAR LAPORAN KOMENTAR DAN BALASAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        if (!in_array($status, [
            'pending',
            'reviewed',
            'rejected',
            'all',
        ], true)) {
            $status = 'pending';
        }

        $reports = ForumCommentReport::query()
            ->with([
                'user:id,name',
                'comment.user:id,name',
                'comment.post:id,user_id,content,status',
                'comment.parent.user:id,name',
                'reviewer:id,name',
            ])
            ->when(
                $status !== 'all',
                fn ($query) => $query->where('status', $status)
            )
            ->orderByRaw(
                "CASE WHEN status = 'pending' THEN 0 ELSE 1 END"
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending' => ForumCommentReport::where('status', 'pending')->count(),
            'reviewed' => ForumCommentReport::where('status', 'reviewed')->count(),
            'rejected' => ForumCommentReport::where('status', 'rejected')->count(),
            'all' => ForumCommentReport::count(),
        ];

        return view(
            'admin.forum.reports.index',
            compact('reports', 'counts', 'status')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 5. SEMBUNYIKAN KOMENTAR DARI LAPORAN
    |--------------------------------------------------------------------------
    */

    public function hide(
        Request $request,
        ForumCommentReport $report
    ) {
        $updated = DB::transaction(function () use ($request, $report) {

            $lockedReport = ForumCommentReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReport->status !== 'pending') {
                return false;
            }

            $comment = ForumComment::query()
                ->whereKey($lockedReport->forum_comment_id)
                ->lockForUpdate()
                ->first();

            if (!$comment) {
                return false;
            }

            if ($comment->status !== 'hidden') {
                $comment->update([
                    'status' => 'hidden',
                ]);
            }

            $this->resolvePendingCommentReports(
                $comment->id,
                $request->user()->id
            );

            return true;
        });

        return redirect()
            ->route('admin.forum.reports.index')
            ->with(
                $updated ? 'success' : 'warning',
                $updated
                    ? 'Komentar atau balasan berhasil disembunyikan dan laporan ditangani.'
                    : 'Laporan sudah ditangani atau konten tidak tersedia.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. TOLAK LAPORAN KOMENTAR
    |--------------------------------------------------------------------------
    */

    public function reject(
        Request $request,
        ForumCommentReport $report
    ) {
        $updated = DB::transaction(function () use ($request, $report) {

            $lockedReport = ForumCommentReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReport->status !== 'pending') {
                return false;
            }

            $lockedReport->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return true;
        });

        return redirect()
            ->route('admin.forum.reports.index')
            ->with(
                $updated ? 'success' : 'warning',
                $updated
                    ? 'Laporan ditolak. Komentar atau balasan tidak diubah.'
                    : 'Laporan ini sudah pernah ditangani.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 7. DAFTAR SELURUH POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function posts(Request $request)
    {
        $status = $request->query('status', 'all');

        if (!in_array($status, [
            'all',
            'published',
            'hidden',
        ], true)) {
            $status = 'all';
        }

        $posts = ForumPost::query()
            ->with('user:id,name')
            ->withCount([
                'likes',
                'comments',
                'reports',
                'reports as pending_reports_count' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])
            ->when(
                $status !== 'all',
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => ForumPost::count(),
            'published' => ForumPost::where('status', 'published')->count(),
            'hidden' => ForumPost::where('status', 'hidden')->count(),
        ];

        return view(
            'admin.forum.posts.index',
            compact('posts', 'counts', 'status')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 8. SEMBUNYIKAN POSTINGAN LANGSUNG DARI ADMIN
    |--------------------------------------------------------------------------
    */

    public function hidePost(
        Request $request,
        ForumPost $post
    ) {
        $changed = DB::transaction(function () use ($request, $post) {

            $lockedPost = ForumPost::query()
                ->whereKey($post->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPost->status === 'hidden') {
                return false;
            }

            $lockedPost->update([
                'status' => 'hidden',
            ]);

            $this->resolvePendingPostReports(
                $lockedPost->id,
                $request->user()->id
            );

            return true;
        });

        return back()->with(
            $changed ? 'success' : 'warning',
            $changed
                ? 'Postingan berhasil disembunyikan dari Forum User.'
                : 'Postingan tersebut sudah disembunyikan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 9. PULIHKAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function restorePost(ForumPost $post)
    {
        $changed = DB::transaction(function () use ($post) {

            $lockedPost = ForumPost::query()
                ->whereKey($post->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPost->status === 'published') {
                return false;
            }

            $lockedPost->update([
                'status' => 'published',
            ]);

            return true;
        });

        return back()->with(
            $changed ? 'success' : 'warning',
            $changed
                ? 'Postingan berhasil dipulihkan dan tampil kembali.'
                : 'Postingan tersebut sudah diterbitkan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 10. DAFTAR LAPORAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function postReports(Request $request)
    {
        $status = $request->query('status', 'pending');

        if (!in_array($status, [
            'pending',
            'reviewed',
            'rejected',
            'all',
        ], true)) {
            $status = 'pending';
        }

        $reports = ForumPostReport::query()
            ->with([
                'user:id,name',
                'post.user:id,name',
                'reviewer:id,name',
            ])
            ->when(
                $status !== 'all',
                fn ($query) => $query->where('status', $status)
            )
            ->orderByRaw(
                "CASE WHEN status = 'pending' THEN 0 ELSE 1 END"
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending' => ForumPostReport::where('status', 'pending')->count(),
            'reviewed' => ForumPostReport::where('status', 'reviewed')->count(),
            'rejected' => ForumPostReport::where('status', 'rejected')->count(),
            'all' => ForumPostReport::count(),
        ];

        return view(
            'admin.forum.post-reports.index',
            compact('reports', 'counts', 'status')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 11. SEMBUNYIKAN POSTINGAN DARI LAPORAN USER
    |--------------------------------------------------------------------------
    */

    public function hideReportedPost(
        Request $request,
        ForumPostReport $report
    ) {
        $updated = DB::transaction(function () use ($request, $report) {

            $lockedReport = ForumPostReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReport->status !== 'pending') {
                return false;
            }

            $post = ForumPost::query()
                ->whereKey($lockedReport->forum_post_id)
                ->lockForUpdate()
                ->first();

            if (!$post) {
                return false;
            }

            if ($post->status !== 'hidden') {
                $post->update([
                    'status' => 'hidden',
                ]);
            }

            $this->resolvePendingPostReports(
                $post->id,
                $request->user()->id
            );

            return true;
        });

        return redirect()
            ->route('admin.forum.post-reports.index')
            ->with(
                $updated ? 'success' : 'warning',
                $updated
                    ? 'Postingan disembunyikan dan laporan berhasil ditangani.'
                    : 'Laporan sudah ditangani atau postingan tidak tersedia.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 12. TOLAK LAPORAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function rejectPostReport(
        Request $request,
        ForumPostReport $report
    ) {
        $updated = DB::transaction(function () use ($request, $report) {

            $lockedReport = ForumPostReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReport->status !== 'pending') {
                return false;
            }

            $lockedReport->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return true;
        });

        return redirect()
            ->route('admin.forum.post-reports.index')
            ->with(
                $updated ? 'success' : 'warning',
                $updated
                    ? 'Laporan postingan ditolak.'
                    : 'Laporan tersebut sudah pernah ditangani.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: SELESAIKAN LAPORAN KOMENTAR PENDING
    |--------------------------------------------------------------------------
    */

    private function resolvePendingCommentReports(
        int $commentId,
        int $adminId
    ): void {
        ForumCommentReport::query()
            ->where('forum_comment_id', $commentId)
            ->where('status', 'pending')
            ->update([
                'status' => 'reviewed',
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: SELESAIKAN LAPORAN POSTINGAN PENDING
    |--------------------------------------------------------------------------
    */

    private function resolvePendingPostReports(
        int $postId,
        int $adminId
    ): void {
        ForumPostReport::query()
            ->where('forum_post_id', $postId)
            ->where('status', 'pending')
            ->update([
                'status' => 'reviewed',
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);
    }
}
