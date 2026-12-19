<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Http\Requests\Auth\AdminTokenRequest;
use App\Services\Admin\AdminAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * API Controller for admin authentication.
 *
 * Handles admin login, profile retrieval, current user role/permissions,
 * and logout using Laravel Sanctum with Spatie permissions integration.
 */
class AdminAuthController extends Controller
{
    /**
     * AdminAuthController constructor.
     *
     * @param AdminAuthService $authService
     */
    public function __construct(
        protected AdminAuthService $authService
    ) {}

    /**
     * Authenticate an admin user and issue a token or session.
     *
     * @param AdminLoginRequest $request
     * @return JsonResponse
     */
    public function login(AdminLoginRequest $request): JsonResponse
    {
        $request->ensureIsNotRateLimited();

        $result = $this->authService->attemptLogin(
            $request->only('email', 'password'),
            $request
        );

        if (!$result['success']) {
            $request->hitRateLimiter();
            return response()->json(['message' => $result['message']], 401);
        }

        $request->clearRateLimiter();

        return ApiResponse::success($result['data'], $result['message']);
    }

    /** Issue a mobile API token without changing the browser's session login flow. */
    public function issueToken(AdminTokenRequest $request): JsonResponse
    {
        $request->ensureIsNotRateLimited();

        $result = $this->authService->issueMobileToken(
            $request->only('email', 'password'),
            $request->string('device_name')->toString()
        );

        if (!$result['success']) {
            $request->hitRateLimiter();
            return ApiResponse::error($result['message'], 401);
        }

        $request->clearRateLimiter();

        return ApiResponse::success($result['data'], $result['message']);
    }

    /** Revoke only the token used by the current device. */
    public function revokeCurrentToken(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if (!$token instanceof PersonalAccessToken) {
            return ApiResponse::error('This request is not authenticated with an API token.', 400);
        }

        $token->delete();

        return ApiResponse::success([], 'This device has been logged out.');
    }

    /**
     * Get the authenticated admin user's full profile.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function profile(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    /**
     * Get the current authenticated admin's role, permissions, and active modules.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        $data = $this->authService->getAdminPermissionsAndModules($request->user());

        return response()->json($data);
    }

    /**
     * Logout the authenticated admin.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request);

        return response()->json(['message' => 'Logged out']);
    }
}
