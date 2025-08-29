<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Name;

class NameController extends Controller
{
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $name = Name::find($id);

        if (!$name) {
            return response()->json(['message' => 'Resource not found.'], 404);
        }

        $name->delete();

        return response()->json(['message' => 'Resource deleted successfully.']);
    }
}
