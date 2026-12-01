<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function authenticateAdmin(Request $request): RedirectResponse
    {
        return $this->authenticate($request, User::ROLE_ADMIN, 'dashboard');
    }

    public function authenticateCashier(Request $request): RedirectResponse
    {
        return $this->authenticate($request, User::ROLE_KASIR, 'menu.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.admin');
    }

    private function authenticate(Request $request, string $role, string $destination): RedirectResponse
    {
        $credentials = $request->validate([
            'username_or_email' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([...$credentials, 'role' => $role])) {
            return back()
                ->withErrors([
                    'username_or_email' => 'Username/email atau kata sandi tidak valid.',
                ])
                ->onlyInput('username_or_email');
        }

        $request->session()->regenerate();

        return redirect()->route($destination);
    }
}
