<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'surname'     => ['required', 'string', 'max:100'],
            'first_name'  => ['required', 'string', 'max:100'],
            'other_name'  => ['nullable', 'string', 'max:100'],
            'name'        => ['required', 'string', 'max:255'], // must exist before validation
            'id_passport' => ['required', 'string', 'max:10', 'unique:users'], // add this

            'phone'       => ['required', 'string', 'max:10'],
            'email'       => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'    => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'surname'    => $data['surname'],
            'first_name' => $data['first_name'],
            'other_name' => $data['other_name'] ?? null,
            'name'       => $data['name'],  // use the already merged full name
            'id_passport' => $data['id_passport'], // add this if users table has this column

            'phone'      => $data['phone'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
        ]);
    }

  public function register(Request $request)
{
    // Generate full name and merge BEFORE validation
    $request->merge([
        'name' => trim(
            ($request->surname ?? '') . ' ' .
            ($request->first_name ?? '') . ' ' .
            ($request->other_name ?? '')
        )
    ]);

    // Validate request including the generated 'name'
    $this->validator($request->all())->validate();

    // Create user
    $user = $this->create([
        'surname'    => $request->surname,
        'first_name' => $request->first_name,
        'other_name' => $request->other_name ?? null,
        'name'       => $request->name,
        'phone'      => $request->phone,
        'id_passport'=> $request->id_passport, // add this

        'email'      => $request->email,
        'password'   => $request->password, // will be hashed in create()
    ]);

    // Save to Biodata
    $user->biodata()->create([
        'surname'    => $request->surname,
        'first_name' => $request->first_name,
        'other_name' => $request->other_name ?? null,
        'phone'      => $request->phone,
        'email'      => $request->email,
        'id_passport'=> $request->id_passport, // add this

    ]);

   // Trigger email verification
event(new Registered($user));

// Login user
Auth::login($user);

// If request is AJAX, return JSON
if ($request->expectsJson()) {
    return response()->json([
        'status' => 'success',
        'redirect' => route('verification.notice')
    ]);
}

// Otherwise, fallback for normal form submission
return redirect()->route('verification.notice');
}
}