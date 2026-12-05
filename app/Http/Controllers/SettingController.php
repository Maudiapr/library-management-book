<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('setting', compact('user'));
    }

    public function update(
        UpdateProfileRequest $request
    ): RedirectResponse {
        $user = $request->user();

        $data = $request->validated();

        $user->username = $data['username'];
        $user->email = $data['email'];

        // Reset email verification if email changes
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Update password only when provided
        if ($request->filled('password')) {
            $user->password = $data['password'];
            $user->remember_token = null;
        }

        $user->save();

        $request->session()->regenerate();

        return redirect()
            ->route('setting')
            ->with('success', 'Profile successfully updated.');
    }
}