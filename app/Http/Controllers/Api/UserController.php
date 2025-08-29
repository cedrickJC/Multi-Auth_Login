<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Soft delete a user.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function softDelete($id): JsonResponse
    {
        $user = DB::table('users')->where('id', $id)->update(['deleted_at' => now()]);

        if ($user) {
            return response()->json(['message' => 'User soft deleted successfully.']);
        }

        return response()->json(['message' => 'User not found or could not be deleted.'], 404);
    }

    /**
     * Update a user's details.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $updated = DB::table('users')->where('id', $id)->update(['name' => $validated['name']]);

        if ($updated) {
            return response()->json(['message' => 'User updated successfully.']);
        }

        return response()->json(['message' => 'Failed to update user.'], 400);
    }

    /**
     * Deactivate a user by setting their status to inactive.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'inactive']);

        return response()->json(['message' => 'User status set to inactive.']);
    }
}
