<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('backend.users.index', compact('users'));
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    public function toggleVerified(User $user)
    {
        $user->update(['is_verified' => !$user->is_verified]);
        return back()->with('success', 'User verification status updated.');
    }

    public function analytics()
    {
        $totalUsers = User::count();
        $totalVerified = User::where('is_verified', true)->count();
        $totalActive = User::where('is_active', true)->count();
        $recentUsers = User::orderBy('created_at', 'desc')->take(10)->get();

        $reports = \App\Report::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $categoryReports = \App\Report::selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $totalReports = \App\Report::count();

        return view('backend.analytics.index', compact(
            'totalUsers', 'totalVerified', 'totalActive', 'recentUsers',
            'reports', 'categoryReports', 'totalReports'
        ));
    }
}
