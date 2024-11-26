<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToProvider($provider)
    {
        session(['redirect' => request('redirect')]);
        return Socialite::driver($provider)->redirect();
    }

    public function handleProvideCallback($provider, Request $request)
    {
        Log::info($request->all());
        // session
        $redirect = session('redirect');
        $email = $request->email;

        // find or create user and send params user get from socialite and provider
        $authUser = $this->findUser($email, $provider);
        session(['redirect' => null]);

        if (is_null($authUser)) return redirect()->route('login')->with('message', 'Akun google yang anda pilih tidak terdaftar');

        // login user
        Auth()->login($authUser, true);

        // setelah login redirect ke dashboard
        return $redirect ? redirect($redirect) : redirect()->route('admin.dashboard');
    }

    public function findUser($email)
    {
        // User berdasarkan email
        $user = User::where('email', $email)->first();

        // Jika Tidak ada user
        if (is_null($user)) {
            return null;
        }

        // return user
        return $user;
    }

    public function tokenGenerator()
    {
        $result = Str::random(40);
        $result = str_replace('$', '', $result);
        $result = str_replace('&', '', $result);
        $result = str_replace('/', '', $result);
        return $result;
    }
}
