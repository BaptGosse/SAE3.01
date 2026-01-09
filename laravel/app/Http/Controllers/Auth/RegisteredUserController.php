<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use OpenApi\Attributes as OA;

/**
 * Controller for user registration.
 *
 * Handles new user registration for both web and API interfaces,
 * including optional club membership and license validation.
 */
class RegisteredUserController extends Controller
{
    /**
     * Display the registration form.
     *
     * @return View The registration page view
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request for web interface.
     *
     * Creates a new user account and automatically logs them in.
     *
     * @param  RegisterRequest  $request  The validated registration request
     * @return RedirectResponse Redirect to home page
     *
     * @throws \Exception If registration fails
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        try {
            $user = $this->registerUser($request);

            Auth::login($user);

            return redirect('/');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Handle an incoming registration request for API interface.
     *
     * Creates a new user account and returns JSON response with user data.
     *
     * @param  RegisterRequest  $request  The validated registration request
     * @return JsonResponse JSON response with success message and user data
     */
    #[OA\Post(
        path: '/api/v1/register',
        summary: 'Register a new user',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['firstname', 'lastname', 'email', 'password', 'password_confirmation', 'birth_date', 'address', 'city', 'postal_code'],
                properties: [
                    new OA\Property(property: 'firstname', type: 'string', example: 'Jean', maxLength: 255),
                    new OA\Property(property: 'lastname', type: 'string', example: 'Dupont', maxLength: 255),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jean.dupont@example.com', maxLength: 255),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '06 12 34 56 78', maxLength: 20),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: 'Password123!',
                        description: 'Minimum 8 characters, must contain uppercase, lowercase, numbers and symbols'
                    ),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'Password123!'),
                    new OA\Property(property: 'birth_date', type: 'string', format: 'date', example: '1990-01-15'),
                    new OA\Property(property: 'address', type: 'string', example: '123 Rue de la Paix', maxLength: 255),
                    new OA\Property(property: 'city', type: 'string', example: 'Paris', maxLength: 100),
                    new OA\Property(property: 'postal_code', type: 'string', example: '75001', maxLength: 20),
                    new OA\Property(property: 'country', type: 'string', nullable: true, example: 'France', maxLength: 100),
                    new OA\Property(property: 'is_licensed', type: 'boolean', example: false),
                    new OA\Property(property: 'license_number', type: 'string', nullable: true, example: 'LIC123456', maxLength: 50, description: 'Required if is_licensed is true'),
                    new OA\Property(property: 'club_id', type: 'string', nullable: true, example: 'CLB001', description: 'Required if is_licensed is true'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User successfully registered',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'User registered successfully'),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'user_id', type: 'string', example: 'USR001'),
                                new OA\Property(property: 'user_firstname', type: 'string', example: 'Jean'),
                                new OA\Property(property: 'user_name', type: 'string', example: 'DUPONT'),
                                new OA\Property(property: 'user_email', type: 'string', example: 'jean.dupont@example.com'),
                                new OA\Property(property: 'user_birth_date', type: 'string', format: 'date', example: '1990-01-15'),
                                new OA\Property(property: 'user_phone', type: 'string', nullable: true, example: '0612345678'),
                                new OA\Property(property: 'user_address', type: 'string', example: '123 Rue de la Paix'),
                                new OA\Property(property: 'user_city', type: 'string', example: 'Paris'),
                                new OA\Property(property: 'user_postal_code', type: 'string', example: '75001'),
                                new OA\Property(property: 'user_country', type: 'string', example: 'France'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.'),
                        new OA\Property(
                            property: 'errors',
                            type: 'object',
                            example: ['email' => ['The email has already been taken.']]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'An error occurred during registration'),
                        new OA\Property(property: 'error', type: 'string'),
                    ]
                )
            ),
        ]
    )]
    public function storeApi(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->registerUser($request);

            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user->makeHidden(['user_password']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'An error occurred during registration',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Core registration logic shared between web and API.
     *
     * Creates a new user with the "Coureur" role and optional club membership.
     * Uses database transactions to ensure data consistency.
     *
     * @param  RegisterRequest  $request  The validated registration request
     * @return User The newly created user
     *
     * @warning User ID generation using User::count() may have concurrency issues
     * in high-load environments. Consider using a database sequence or UUID.
     */
    private function registerUser(RegisterRequest $request): User
    {
        DB::beginTransaction();
        $userId = 'USR'.str_pad((string) (User::count() + 1), 3, '0', STR_PAD_LEFT);

        $user = User::query()->create([
            'user_id' => $userId,
            'user_firstname' => $request->firstname,
            'user_name' => strtoupper($request->lastname),
            'user_email' => $request->email,
            'user_password' => $request->password,
            'user_birth_date' => $request->birth_date,
            'user_phone' => $request->phone ? str_replace([' ', '.', '-'], '', $request->phone) : null,
            'user_address' => $request->address,
            'user_city' => $request->city,
            'user_postal_code' => $request->postal_code,
            'user_country' => $request->country ?? 'France',
            'user_medical_doc_path' => null,
        ]);

        $user->roles()->attach(5);

        if ($request->boolean('is_licensed') && $request->filled('club_id') && $request->filled('license_number')) {
            Member::query()->create([
                'user_id' => $user->user_id,
                'club_id' => $request->club_id,
                'memb_license_number' => $request->license_number,
            ]);
        }

        DB::commit();

        event(new Registered($user));

        return $user;
    }
}
