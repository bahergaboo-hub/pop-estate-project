<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function list()
    {
        if (Auth::check()) {
            return redirect()->route('properties.list');
        }

        return view('auth.login');
    }

    public function edit(Request $request)
    {
        if ($request->is('password/change')) {
            return view('auth.password');
        }

        return view('auth.register');
    }

    public function save(Request $request)
    {
        $action = $request->input('action', 'login');

        if ($action === 'register') {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'phone' => ['nullable', 'string', 'max:30'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => bcrypt($validated['password']),
            ]);

            $user->syncRoles('buyer');

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('properties.list')
                ->with('success', 'Your account was created successfully.');
        }

        if ($action === 'password') {
            $validated = $request->validate([
                'old_password' => ['required', 'string'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $user = $request->user();

            if (! $user || ! Hash::check($validated['old_password'], $user->password)) {
                return back()->withErrors([
                    'old_password' => 'The old password is incorrect.',
                ]);
            }

            $user->update([
                'password' => bcrypt($validated['password']),
            ]);

            return back()->with('success', 'Password updated successfully.');
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable'],
        ]);

        if (Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('properties.list'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function delete(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}
