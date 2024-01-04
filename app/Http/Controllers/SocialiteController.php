<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    public function redirectToProvider($provider)
    {
        $sess = [
            'event',
            'user_verifikasi',
            'redirect',
            'token',
        ];

        foreach ($sess as $ses) session(["$ses" => null]); // reset semua session
        if (request('event')) {
            $event = request('event');
            if (($event == config('app.login_event.verifikasi_tahapan') || $event == config('app.login_event.verifikasi_profile'))) {
                session(['event' => $event]);
                session(['user_verifikasi' => auth()->user()]);
            }
        }
        $provider_url = config('app.login_provider');
        $provider_redirect = route('login.porvider.callback', $provider);
        $token = $this->tokenGenerator();

        session(['redirect' => request('redirect')]);
        session(['token' => $token]);
        return redirect("$provider_url?redirect=$provider_redirect&token=$token");
    }

    public function handleProvideCallback($provider, Request $request)
    {
        // session
        $event = session('event');
        $user_ses = session('user_verifikasi');
        $redirect = session('redirect');
        $token = session('token');
        $email = $request->email;

        // cek token
        if ($token != $request->token) return redirect($redirect)->with('message', 'Akses token tidak sesuai. Silahkan hubungi administrator website.');

        // find or create user and send params user get from socialite and provider
        $authUser = $this->findUser($email, $provider);
        session(['redirect' => null]);

        if (is_null($authUser)) {
            return redirect()->route('login')->with('message', 'Akun google yang anda pilih tidak terdaftar');
        }

        // login user
        Auth()->login($authUser, true);

        // setelah login redirect ke dashboard
        return $redirect ? redirect($redirect) : redirect()->route('dashboard');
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
