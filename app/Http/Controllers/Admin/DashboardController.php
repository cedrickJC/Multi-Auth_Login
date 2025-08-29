<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get all users including soft deleted ones
        $users = User::withTrashed()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->is_admin ? 'Admin' : 'User',
                    'is_admin' => $user->is_admin,
                    'status' => $user->deleted_at ? 'Deleted' : 'Active',
                    'deleted_at' => $user->deleted_at ? $user->deleted_at->format('Y-m-d H:i:s') : null,
                    'created_at' => $user->created_at->format('Y-m-d H:i:s')
                ];
            });

        // Get statistics
        $stats = [
            'total_users' => User::withTrashed()->count(),
            'active_users' => User::whereNull('deleted_at')->count(),
            'admin_users' => User::where('is_admin', true)->count(),
            'deleted_users' => User::onlyTrashed()->count()
        ];

        return view('admin.dashboard', [
            'users' => $users,
            'stats' => $stats,
            'currentUser' => Auth::user()
        ]);
    }

    /**
     * Display the dashboard overview.
     *
     * @return \Illuminate\View\View
     */
    public function overview()
    {
        $data = [
            'totalUsers' => User::withTrashed()->count(),
            'activeUsers' => User::whereNull('deleted_at')->count(),
            'adminUsers' => User::where('is_admin', true)->count(),
            'recentUsers' => User::latest()->take(5)->get()
        ];
        
        return view('admin.dashboard.overview', $data);
    }
}
