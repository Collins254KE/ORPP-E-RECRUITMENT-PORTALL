<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Biodata;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function userLogin()
    {
        return view('auth.login');
    }

    /**
     * Show registration form
     */
    public function userRegistration()
    {
        return view('auth.register');
    }

    /**
     * Handle login via email or ID/Passport
     */
    public function signin(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'psw' => 'required|min:6',
        ]);

        $login = $request->input('login');
        $password = $request->input('psw');

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'id_passport';
        $user = User::where($field, $login)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials',
            ], 401);
        }

        Auth::login($user);

        // Admin bypasses email verification
        if ($user->email === 'collinskiprotich2018@gmail.com') {
            return response()->json([
                'status' => 'success',
                'redirect' => url('/admin/dashboard'),
            ]);
        }

        // Normal users must verify email
        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'status' => 'success',
                'redirect' => url('/dashboard'),
            ]);
        }

        return response()->json([
            'status' => 'verify',
            'redirect' => url('/email/verify'),
        ]);
    }

    /**
     * Handle user registration
     */
  public function signup(Request $request)
{
    $request->validate([
        'surname' => 'required|string|max:255',
        'first_name' => 'required|string|max:255',
        'other_name' => 'nullable|string|max:255',
        'id_passport' => 'required|string|max:20|unique:users',
        'phone' => 'required|string|max:15|unique:users',
        'email' => 'required|string|email|max:255|unique:users',
        'psw' => 'required|string|min:6|confirmed',
    ]);

    try {
        // Create user
        $user = User::create([
            'name' => trim("{$request->surname} {$request->first_name} {$request->other_name}"),
            'surname' => $request->surname,
            'first_name' => $request->first_name,
            'other_name' => $request->other_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'id_passport' => $request->id_passport,
            'password' => Hash::make($request->psw),
            'disability_status' => 'no',
        ]);

        // Save biodata
        //Biodata::create([
            //'user_id' => $user->id,
            //'surname' => $request->surname,
            //'first_name' => $request->first_name,
            //'other_name' => $request->other_name,
            //'email' => $request->email,
            //'phone' => $request->phone,
            //'id_passport' => $request->id_passport,
       // ]);

        // Trigger email verification
       /* try {event(new Registered($user));


        }catch(){

        }*/
        Auth::login($user);

        // Always return JSON redirect for consistency (works with AJAX)
        return response()->json([
            'status' => 'success',
            'redirect' => url("/email/verify?email={$request->input('email')}")
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'errors' => ['exception' => [$e->getMessage()]]
        ], 500);
    }
}

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }

    /**
     * Send password reset link
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['status' => 'success'])
            : response()->json(['status' => 'error', 'message' => __($status)]);
    }

    /**
     * Show reset password form
     */
    public function showResetForm()
    {
        return view('auth.reset-password');
    }
}
