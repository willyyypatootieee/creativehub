<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('admin.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->safe()->only(['email', 'password']), $request->boolean('remember')) || ! $request->user()?->hasRole('admin')) {
            Auth::logout();

            return back()->withErrors(['email' => 'Invalid administrator credentials.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return to_route('admin.dashboard');
    }
}
