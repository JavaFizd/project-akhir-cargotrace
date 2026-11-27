<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'company_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country_code' => ['nullable', 'string', 'size:2'],
        ]);

        // Public API registration strictly creates CUSTOMER accounts to prevent privilege escalation
        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_CUSTOMER,
            'company_name' => $validated['company_name'] ?? $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'country_code' => strtoupper($validated['country_code'] ?? 'ID'),
            'is_active' => true,
            'locale' => 'en',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        $this->auditLogService->record(
            actor: $user,
            action: 'USER_REGISTERED',
            entityType: 'User',
            entityId: $user->id,
            description: "Customer registered via API: {$user->email}.",
        );

        return response()->json([
            'success' => true,
            'message' => 'Registration successful.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        /** @var User|null $user */
        $user = User::query()->where('email', $validated['email'])->first();

        if ($user === null || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password credentials.',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Account is deactivated. Please contact administrator.',
            ], 403);
        }

        $token = $user->createToken($validated['device_name'] ?? 'cargotrace-api')->plainTextToken;

        $this->auditLogService->record(
            actor: $user,
            action: 'API_LOGIN',
            entityType: 'User',
            entityId: $user->id,
            description: "Authenticated via Sanctum API ({$user->role}).",
        );

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if ($token !== null) {
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out and token revoked.',
        ], 200);
    }

    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'unread_notifications' => $user->appNotifications()->whereNull('read_at')->count(),
            ],
        ], 200);
    }
}
