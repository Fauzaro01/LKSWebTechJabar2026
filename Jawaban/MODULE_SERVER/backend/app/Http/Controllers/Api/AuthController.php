<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * A1: Register a new user account.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
        ]);

        $token = $user->createToken($this->tokenName($request))->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registration successful',
            'data' => $this->withToken($user, $token),
        ], 201);
    }

    /**
     * A2: Authenticate a user using email and password.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username or password incorrect',
            ], 401);
        }

        $token = $user->createToken($this->tokenName($request))->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful',
            'data' => $this->withToken($user, $token),
        ], 200);
    }

    /**
     * A3: Log out the current device by revoking only the token used
     * to authenticate the current request.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logout successful',
        ], 200);
    }

    /**
     * Build the data payload combining the user resource with its
     * freshly issued plain-text token.
     *
     * @return array<string, mixed>
     */
    private function withToken(User $user, string $token): array
    {
        return [
            ...(new UserResource($user))->resolve(),
            'token' => $token,
        ];
    }

    /**
     * A human-readable name for the issued token, derived from the
     * requesting device/user agent so multiple device sessions stay
     * distinguishable (used by A3 to revoke a single device only).
     */
    private function tokenName(Request $request): string
    {
        return $request->userAgent() ?: 'api-token';
    }
}
