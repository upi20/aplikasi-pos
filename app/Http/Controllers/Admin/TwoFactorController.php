<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;

class TwoFactorController extends Controller
{
    /**
     * Show the two factor authentication settings page.
     */
    public function index(Request $request)
    {
        $page_attr = [
            'title' => 'Two-Factor Authentication',
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => 'admin.dashboard'],
                ['name' => 'Profile', 'url' => 'admin.profile'],
            ],
        ];

        $user = $request->user();
        $twoFactorEnabled = $user->two_factor_confirmed_at !== null;
        $recoveryCodes = $twoFactorEnabled ? json_decode(decrypt($user->two_factor_recovery_codes), true) : [];

        // URLs for JavaScript
        $url_enable = route('admin.two-factor.enable');
        $url_confirm = route('admin.two-factor.confirm');
        $url_disable = route('admin.two-factor.disable');
        $url_recovery_codes = route('admin.two-factor.recovery-codes');
        $recovery_codes_json = json_encode($recoveryCodes);

        $view = path_view('pages.admin.two_factor.index');
        $data = compact(
            'page_attr',
            'view',
            'twoFactorEnabled',
            'recoveryCodes',
            'url_enable',
            'url_confirm',
            'url_disable',
            'url_recovery_codes',
            'recovery_codes_json'
        );
        $data['compact'] = $data;
        return view($view, $data);
    }

    /**
     * Enable two factor authentication for the user.
     */
    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        try {
            $enable($request->user());

            $user = $request->user()->fresh();

            return response()->json([
                'success' => true,
                'svg' => $user->twoFactorQrCodeSvg(),
                'secret' => decrypt($user->two_factor_secret),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Confirm two factor authentication for the user.
     */
    public function confirm(Request $request, ConfirmTwoFactorAuthentication $confirm)
    {
        try {
            $request->validate([
                'code' => ['required', 'string'],
            ]);

            $confirm($request->user(), $request->code);

            $user = $request->user()->fresh();
            $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

            return response()->json([
                'success' => true,
                'recovery_codes' => $recoveryCodes,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kode tidak valid. Pastikan Anda memasukkan kode 6 digit yang benar dari aplikasi authenticator.',
            ], 422);
        }
    }

    /**
     * Disable two factor authentication for the user.
     */
    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        try {
            $request->validate([
                'password' => ['required', 'string'],
            ]);

            $user = $request->user();

            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password yang Anda masukkan salah.',
                ], 422);
            }

            $disable($user);

            return response()->json([
                'success' => true,
                'message' => 'Two-factor authentication berhasil dinonaktifkan.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Regenerate recovery codes for the user.
     */
    public function regenerateRecoveryCodes(Request $request, GenerateNewRecoveryCodes $generate)
    {
        try {
            $generate($request->user());

            $user = $request->user()->fresh();
            $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

            return response()->json([
                'success' => true,
                'recovery_codes' => $recoveryCodes,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
