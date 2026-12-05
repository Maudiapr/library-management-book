<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        User::create(
            $request->safe()->only([
                'username',
                'email',
                'password',
            ])
        );

        return redirect()
            ->route('login')
            ->with('success', 'Account created successfully. Please log in.');
    }
}