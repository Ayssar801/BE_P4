<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'rolename' => ['required', 'string', 'in:patient,tandarts,mondhygienist,assistent,praktijkmanagement'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rolename' => $request->rolename,
        ]);

        event(new Registered($user));

        Auth::login($user);

        $role = strtolower($user->rolename ?? '');

        return redirect(match($role) {
            'patient' => route('patient.index', absolute: false),
            'tandarts' => route('tandarts.index', absolute: false),
            'mondhygienist' => route('mondhygienist.index', absolute: false),
            'assistent' => route('assistent.index', absolute: false),
            'praktijkmanagement' => route('praktijkmanagement.index', absolute: false),
            default => route('dashboard', absolute: false),
        });
    }
}
