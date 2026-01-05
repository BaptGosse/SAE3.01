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
            $user = User::query()->create([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'password' => $request->password,
                'birth_date' => $request->birth_date,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            // Si l'utilisateur est licencié, créer l'entrée dans vik_member
            if ($request->boolean('is_licensed') && $request->filled('club_id') && $request->filled('license_number')) {
                Member::query()->create([
                    'user_id' => $user->id,
                    'club_id' => $request->club_id,
                    'license_number' => $request->license_number,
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
