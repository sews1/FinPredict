<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    private const DEFAULT_CATEGORIES = [
        'income' => ['Gaji', 'Bonus', 'Investasi', 'Hadiah', 'Lainnya'],
        'expense' => [
            'Makanan & Minuman',
            'Transportasi',
            'Tagihan',
            'Belanja',
            'Kesehatan',
            'Pendidikan',
            'Hiburan',
            'Tabungan/Investasi',
            'Target Keuangan',
            'Cicilan & Utang',
            'Lainnya',
        ],
    ];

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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            foreach (self::DEFAULT_CATEGORIES as $type => $names) {
                foreach ($names as $name) {
                    $user->categories()->create([
                        'name' => $name,
                        'type' => $type,
                    ]);
                }
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
