<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use OpenApi\Attributes as OA;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request (Web).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        Log::info('User logged in', ['user_id' => Auth::id()]);

        return redirect()->intended('/');
    }

    /**
     * Handle an incoming authentication request (API).
     */
    #[OA\Post(
        path: '/api/v1/login',
        summary: 'Authenticate a user',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jean.dupont@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'Password123!'),
                    new OA\Property(property: 'remember', type: 'boolean', example: false, description: 'Remember the user'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User successfully authenticated',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Login successful'),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'user_id', type: 'string', example: 'USR001'),
                                new OA\Property(property: 'user_firstname', type: 'string', example: 'Jean'),
                                new OA\Property(property: 'user_name', type: 'string', example: 'DUPONT'),
                                new OA\Property(property: 'user_email', type: 'string', example: 'jean.dupont@example.com'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error or invalid credentials',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.'),
                        new OA\Property(
                            property: 'errors',
                            type: 'object',
                            example: ['email' => ['Ces identifiants ne correspondent pas à nos enregistrements.']]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 429,
                description: 'Too many login attempts',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Too many login attempts.'),
                        new OA\Property(
                            property: 'errors',
                            type: 'object',
                            example: ['email' => ['Trop de tentatives de connexion. Veuillez réessayer dans 60 secondes.']]
                        ),
                    ]
                )
            ),
        ]
    )]
    public function storeApi(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $user = Auth::user();

        return response()->json([
            'message' => 'Login successful',
            'user' => $user->makeHidden(['user_password']),
        ], 200);
    }

    /**
     * Destroy an authenticated session (Web).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Destroy an authenticated session (API).
     */
    #[OA\Post(
        path: '/api/v1/logout',
        summary: 'Logout a user',
        tags: ['Authentication'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User successfully logged out',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Logout successful'),
                    ]
                )
            ),
        ]
    )]
    public function destroyApi(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        return response()->json([
            'message' => 'Logout successful',
        ], 200);
    }
}
