<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check() && $request->is('/')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Invalid email address or password.'])
                ->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'This account is currently deactivated. Please contact your administrator.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        session(['locale' => $user->locale ?? 'en']);

        $this->auditLogService->record(
            actor: $user,
            action: 'WEB_LOGIN',
            entityType: 'User',
            entityId: $user->id,
            description: "Signed into web portal as {$user->role}.",
        );

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user instanceof User) {
            $this->auditLogService->record(
                actor: $user,
                action: 'WEB_LOGOUT',
                entityType: 'User',
                entityId: $user->id,
                description: 'Signed out from web portal.',
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function switchLocale(Request $request, string $lang): RedirectResponse
    {
        $locale = in_array($lang, ['en', 'id'], true) ? $lang : 'en';
        session(['locale' => $locale]);

        if ($user = $request->user()) {
            $user->update(['locale' => $locale]);
        }

        return back();
    }
}
