<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\User;
use App\Models\ForumPost;
use App\Models\ForumPostReport;
use App\Models\ForumCommentReport;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('admin.dashboard', [
            'user' => $user,

            // STATISTIK USER DAN ADMIN
            'totalUsers' => User::where('role', 'user')->count(),

            'totalAdmins' => User::whereIn('role', [
                'admin',
                'super_admin',
            ])->count(),

            // STATISTIK KATALOG GERAKAN
            'totalExercises' => Exercise::count(),

            'publishedExercises' => Exercise::where(
                'status',
                'published'
            )->count(),

            // STATISTIK MODERASI KOMUNITAS
            'totalPosts' => ForumPost::count(),

            'hiddenPosts' => ForumPost::where(
                'status',
                'hidden'
            )->count(),

            'pendingPostReports' => ForumPostReport::where(
                'status',
                'pending'
            )->count(),

            'pendingCommentReports' => ForumCommentReport::where(
                'status',
                'pending'
            )->count(),
        ]);
    }
}
