<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardOverviewController extends Controller
{
    public function index()
    {
        try {
            // Get admin users (either by is_admin flag or roles)
            $admins = User::where(function($query) {
                $query->where('is_admin', true)
                      ->orWhereRaw("JSON_CONTAINS(COALESCE(roles,'[]'), '\"admin\"')");
            })
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->get();

            // Get regular users (where is_admin = 0)
            $regularUsers = User::where('is_admin', 0)
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->get();
                
            // Get count of new users this month
            $newUsersThisMonth = User::where('is_admin', 0)
                ->whereNull('deleted_at')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            // Get deleted accounts
            $deletedAccounts = User::onlyTrashed()
                ->orderBy('deleted_at', 'desc')
                ->get();

            // Additional statistics
            $stats = [
                'total_users' => $regularUsers->count() + $admins->count(),
                'new_users_this_month' => $newUsersThisMonth,
                'deleted_this_month' => $deletedAccounts->where('deleted_at', '>=', now()->startOfMonth())->count(),
                'regular_users' => $regularUsers->count()
            ];

            return view('admin.dashboard.overview', compact('admins', 'regularUsers', 'deletedAccounts', 'stats'));

        } catch (\Exception $e) {
            Log::error('Error in dashboard overview: ' . $e->getMessage());
            return view('admin.dashboard.overview', [
                'admins' => collect([]),
                'regularUsers' => collect([]),
                'deletedAccounts' => collect([]),
                'stats' => [
                    'total_users' => 0,
                    'new_users_this_month' => 0,
                    'deleted_this_month' => 0
                ],
                'error' => 'There was an error fetching the dashboard data.'
            ]);
        }

        // Get soft deleted accounts
        $deletedAccounts = User::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total_users' => $admins->count() + $regularUsers->count(),
            'total_admins' => $admins->count(),
            'total_regular_users' => $regularUsers->count(),
            'total_deleted' => $deletedAccounts->count(),
            'latest_user' => User::whereNull('deleted_at')->latest()->first(),
            'latest_admin' => $admins->first(),
            'latest_deleted' => $deletedAccounts->first(),
            'users_this_month' => User::whereNull('deleted_at')
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        return view('admin.dashboard.overview', compact(
            'admins', 
            'regularUsers', 
            'deletedAccounts',
            'stats'
        ));
    }
}
