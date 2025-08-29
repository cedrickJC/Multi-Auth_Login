<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\Rules\Password;

class NewPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showNewPasswordForm()
    {
        return view('auth.new-password');
    }

    public function setNewPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $user = User::find(Auth::id());
        $user->password = $request->password;
        $user->save();

        return redirect()->route('home')->with('status', 'Password has been set successfully.');
    }
}
