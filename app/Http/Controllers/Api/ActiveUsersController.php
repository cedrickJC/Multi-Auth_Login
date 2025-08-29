<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ActiveUsersController extends Controller
{
    public function index()
    {
        // Fetch active users from the database based on a condition
        $activeUsers = \Illuminate\Support\Facades\DB::table('users')->where('is_active', true)->get(['id', 'name', 'email']);

        return response()->json(['users' => $activeUsers]);
    }
}
