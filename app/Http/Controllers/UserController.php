<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Get the currently logged in user
        $user = auth()->user();
        
        try {
            // Simple query to get regular users
            $regularUsers = User::where('is_admin', 0)
                ->orderBy('created_at', 'desc')
                ->get();

            // Get soft deleted users
            $deletedUsers = User::onlyTrashed()
                ->orderBy('deleted_at', 'desc')
                ->get();

            // Log the counts for debugging
            Log::info('Regular Users Count: ' . $regularUsers->count());
            Log::info('Deleted Users Count: ' . $deletedUsers->count());

            // Calculate statistics
            $stats = [
                'total_regular_users' => $regularUsers->count(),
                'total_deleted_users' => $deletedUsers->count(),
                'users_this_month' => $regularUsers->where('created_at', '>=', now()->startOfMonth())->count(),
                'latest_user' => $regularUsers->first(),
                'latest_deleted' => $deletedUsers->first(),
            ];

            return view('user.dashboard', compact('user', 'regularUsers', 'deletedUsers', 'stats'));
            
        } catch (\Exception $e) {
            Log::error('Error fetching users: ' . $e->getMessage());
            return view('user.dashboard', [
                'user' => $user,
                'regularUsers' => collect([]),
                'deletedUsers' => collect([]),
                'stats' => [
                    'total_regular_users' => 0,
                    'total_deleted_users' => 0,
                    'users_this_month' => 0,
                    'latest_user' => null,
                    'latest_deleted' => null,
                ],
                'error' => 'There was an error fetching the user data.'
            ]);
        }

        // Get statistics
        $stats = [
            'total_regular_users' => User::where('is_admin', 0)->whereNull('deleted_at')->count(),
            'total_deleted_users' => User::onlyTrashed()->count(),
            'users_this_month' => User::where('is_admin', 0)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'latest_user' => User::where('is_admin', 0)
                ->whereNull('deleted_at')
                ->latest()
                ->first(),
            'latest_deleted' => User::onlyTrashed()
                ->latest('deleted_at')
                ->first(),
        ];

        return view('user.dashboard', compact('user', 'regularUsers', 'deletedUsers', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Profile updated successfully');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Password changed successfully');
    }
}
