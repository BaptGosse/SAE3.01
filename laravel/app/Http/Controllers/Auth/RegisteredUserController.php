<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            // Générer un ID utilisateur unique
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

            // Attribuer automatiquement le rôle "Coureur" (ID 5)
            $user->roles()->attach(5);

            // Si l'utilisateur est licencié, créer l'entrée dans vik_member
            if ($request->boolean('is_licensed') && $request->filled('club_id') && $request->filled('license_number')) {
                Member::query()->create([
                    'user_id' => $user->user_id,
                    'club_id' => $request->club_id,
                    'memb_license_number' => $request->license_number,
                ]);
            }

            DB::commit();

            event(new Registered($user));

            Auth::login($user);

            return redirect('/');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
