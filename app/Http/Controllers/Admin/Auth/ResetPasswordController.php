<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    protected $redirectTo = '/admin/login';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function reset(Request $request)
    {
        $request->validate($this->rules(), $this->validationErrorMessages());

        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return $this->sendResetFailedResponse($request, Password::INVALID_USER);
        }

        if (!$user->is_admin && !in_array('admin', (array)json_decode($user->roles, true))) {
            return $this->sendResetFailedResponse($request, 'passwords.user');
        }

        // Check if token is valid
        $tokenValid = app('auth.password.broker')->tokenExists($user, $request->token);
        
        if (!$tokenValid) {
            return $this->sendResetFailedResponse($request, Password::INVALID_TOKEN);
        }

        // Reset the password
        $user->password = bcrypt($request->password);
        $user->save();

        // Delete the token
        app('auth.password.broker')->deleteToken($user);

        // Return success response
        return $this->sendResetResponse($request, Password::PASSWORD_RESET);
    }

    protected function resetPassword($user, $password)
    {
        $user->password = Hash::make($password);
        $user->save();

        event(new PasswordReset($user));
    }

    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ];
    }

    protected function credentials(Request $request)
    {
        return $request->only(
            'email', 'password', 'password_confirmation', 'token'
        );
    }

    protected function sendResetResponse(Request $request, $response)
    {
        return redirect($this->redirectPath())
            ->with('status', 'Your password has been reset successfully. Please login with your new password.');
    }
}
