<?php

namespace App\Http\Controllers\Auth;    

// AÑADE ESTA LÍNEA AQUÍ:
use App\Http\Controllers\Controller; 

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class SocialController extends Controller
{
    public function redirect($provider)
    {
        // Forzamos la configuración aquí para asegurar que no tome valores incorrectos
        $config = match ($provider) {
            'google' => [
                'client_id'     => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect'      => config('services.google.redirect'),
            ],
            'github' => [
                'client_id'     => config('services.github.client_id'),
                'client_secret' => config('services.github.client_secret'),
                'redirect'      => config('services.github.redirect'),
            ],
            default => abort(404),
        };

        return Socialite::buildProvider('Laravel\Socialite\Two\\' . ucfirst($provider) . 'Provider', $config)
            ->redirect();
    }

    public function callback($provider)
    {
        $config = match ($provider) {
            'google' => [
                'client_id'     => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect'      => config('services.google.redirect'),
            ],
            'github' => [
                'client_id'     => config('services.github.client_id'),
                'client_secret' => config('services.github.client_secret'),
                'redirect'      => config('services.github.redirect'),
            ],
            default => abort(404),
        };

        $socialUser = Socialite::buildProvider('Laravel\Socialite\Two\\' . ucfirst($provider) . 'Provider', $config)
            ->stateless()
            ->user();

        $user = User::updateOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'password' => Hash::make(Str::random(16)),
            ]
        );

        Auth::login($user);
        return redirect('/home');
    }
}