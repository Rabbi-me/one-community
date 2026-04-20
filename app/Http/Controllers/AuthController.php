<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // login page show
    public function loginForm(Request $request)
    {
        $intent = $request->query('type', 'user');

        if (Auth::check()) {
            // Special Case: If they are NOT the admin but want to access the Admin Login Form, 
            // let them see the form so they can switch accounts.
            if ($intent === 'admin' && Auth::user()->email !== 'admin@gmail.com') {
                return view('login');
            }

            // Normal redirection for already authenticated users
            if (Auth::user()->email === 'admin@gmail.com') {
                return redirect('/users');
            }
            return redirect('/profile');
        }
        return view('login');
    }

    // user login page show (Dedicated - Infinite Entry allowed)
    public function userLoginForm(Request $request)
    {
        // Removed Auth::check() redirect to allow infinite multiple entries
        return view('userlogin');
    }

    // form submit handle (Hybrid Register & Login)
    public function loginSubmit(Request $request)
    {
        $loginType = $request->input('login_type', 'user');

        if ($loginType === 'admin') {
            // ADMIN LOGIN: Requires Email and Password
            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            // Ensure the admin account exists (using credentials provided by user previously)
            if ($request->email === 'admin@gmail.com') {
                $admin = User::where('email', 'admin@gmail.com')->first();
                if (!$admin) {
                    User::create([
                        'name' => 'Administrator',
                        'email' => 'admin@gmail.com',
                        'password' => Hash::make($request->password), // Using the password entered (e.g. 123456)
                    ]);
                }
            }

            if (Auth::attempt($request->only('email', 'password'))) {
                $request->session()->regenerate();
                
                if (Auth::user()->email === 'admin@gmail.com') {
                    return redirect('/users');
                }
                
                return redirect('/profile');
            }

            return back()->withErrors([
                'email' => 'Invalid admin credentials.',
            ])->onlyInput('email');

        } else {
            // USER LOGIN: Only Requires Name and Email
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email'],
            ]);

            // Registration/Entry logic
            $user = User::where('email', $request->email)->first();

            // Handle Image Upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/users'), $filename);
                $imagePath = 'images/users/' . $filename;
            }

            if (!$user) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make(Str::random(16)), // Unused password
                    'image' => $imagePath,
                ]);
            } else {
                // Update name and image if they exist
                $user->update([
                    'name' => $request->name,
                    'image' => $imagePath ?? $user->image
                ]);
            }

            // Flash the data to the session so the success page can show it
            // This allows anyone (even admin) to see the success message without 
            // necessarily logging in as that new user.
            return redirect('/profile')->with([
                'success_name' => $user->name,
                'success_email' => $user->email,
                'success_image' => $user->image,
                'status' => 'user login Successful'
            ]);
        }
    }

    // Success/Profile page
    public function profile()
    {
        // Priority to flashed session data (for infinite re-entry flow)
        if (session()->has('success_name')) {
            return view('show', [
                'name' => session('success_name'),
                'email' => session('success_email'),
                'image' => session('success_image'),
                'message' => session('status')
            ]);
        }

        // Fallback to currently logged in user
        if (Auth::check()) {
            $user = Auth::user();
            return view('show', [
                'name' => $user->name,
                'email' => $user->email,
                'image' => $user->image,
                'message' => 'Login Successful'
            ]);
        }
        
        return redirect('/user-login');
    }

    // logout function
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // show all users (Protected - Admin Only)
    public function allUsers()
    {
        if (!Auth::check() || Auth::user()->email !== 'admin@gmail.com') {
            return redirect('/home')->with('error', 'Unauthorized access.');
        }

        $users = User::all();
        return view('users', compact('users'));
    }

    // delete user (Protected - Admin Only)
    public function deleteUser(User $user)
    {
        if (!Auth::check() || Auth::user()->email !== 'admin@gmail.com') {
            return redirect('/home')->with('error', 'Unauthorized access.');
        }

        // Prevent self-deletion
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}