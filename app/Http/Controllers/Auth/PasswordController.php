<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Show the password edit page (tema mengikuti role user yang login).
     */
    public function edit(Request $request)
    {
        return match ($request->user()->role) {
            'dokter' => view('dokter.password'),
            'pasien' => view('user.password'),
            'admin'  => view('admin.password'),
            // role lain masih memakai halaman profile bawaan Breeze
            default  => view('profile.edit'),
        };
    }

    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}