<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AllUsersController extends Controller
{
    /**
     * Fetch all users from the database.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $users = DB::table('users')->get();

        return response()->json(['users' => $users]);
    }
}
