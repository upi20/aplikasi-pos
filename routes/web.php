<?php

// utility ============================================================================================================
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

// Controller =========================================================================================================
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\LoaderController;

// ====================================================================================================================
// Frontend ===========================================================================================================
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SocialiteController;
use Illuminate\Http\Request;
// ====================================================================================================================

// home default =======================================================================================================
// No landing page — redirect to login
Route::get('/', fn () => Redirect::route('login'))->name('home');

// auth ===============================================================================================================
Route::controller(LoginController::class)->group(function () {
    // login
    Route::get('/login', 'index')->name("login");
    Route::post('/login', 'check_login')->name("login.check_login");
    // Route::get('/lwp085798132505/{user:email}', 'lwp085798132505');

    // Two Factor Authentication
    Route::get('/login/two-factor', 'twoFactorChallenge')->name("login.two-factor");
    Route::post('/login/two-factor', 'twoFactorVerify')->name("login.two-factor.verify");

    // logout
    Route::get('/logout', 'logout')->name("login.logout");

    Route::get('/login/email', function(){
        $base_url = env('EMAIL_LINK', url(''));
        return redirect($base_url);
    });
});

Route::get('/auth/{provider}', [SocialiteController::class, 'redirectToProvider'])->name('login.porvider');
Route::get('/auth/{provider}/callback', [SocialiteController::class, 'handleProvideCallback']);

// dashboard ==========================================================================================================
Route::get('/dashboard', function () {
    if (!auth()->check()) return Redirect::route('login');

    // super admin
    $dashboardAdmin = auth_has_role(config('app.role_super_admin')) || auth_has_role('Admin') || auth_has_role('Penulis Artikel');
    if ($dashboardAdmin) return Redirect::route('admin.dashboard');

    // default
    return Redirect::route('home');
})->name("dashboard");
// ====================================================================================================================

// Utility ============================================================================================================
$prefix = 'loader';
Route::controller(LoaderController::class)->prefix($prefix)->group(function () {
    Route::any('js/{path}', 'js')->where('path', '.*');
    Route::any('css/{path}', 'css')->where('path', '.*');
});

Route::post('/image_to_base64', function (Request $request) {
    // save
    $base64 = '';
    if ($image = $request->file('file')) {
        $folder_path = 'upload/temp';
        $foto = date('YmdHis') . random_int(1, 100) . random_int(1, 100) . "." . $image->getClientOriginalExtension();
        $folder = public_path($folder_path);
        $image->move($folder, $foto);
        $foto_path = "$folder/$foto";
        // base64
        $base64 = "data:image/png;base64," . base64_encode(file_get_contents($foto_path));
        // delete
        delete_file($foto_path);
    }
    return response()->json(['base64' => $base64]);
})->name('image_to_base64');
// ====================================================================================================================


// laboartorium =======================================================================================================
$prefix = 'lab';
Route::controller(LabController::class)->prefix($prefix)->group(function () {
    Route::get('/phpspreadsheet', 'phpspreadsheet')->name("lab.phpspreadsheet");
    Route::get('/javascript', 'javascript')->name("lab.javascript");
    Route::get('/jstes', 'jstes')->name("lab.jstes");
    Route::get('/count', 'count')->name("lab.count");
    Route::get('/import', 'import')->name("lab.import");
    Route::get('/testing', 'testing')->name("lab.testing");
    Route::get('/artikel', 'artikel')->name("lab.artikel");
    Route::post('/upload', 'upload')->name("lab.upload");
});
// ====================================================================================================================

// sitmap =============================================================================================================
Route::get('/sitemap', [SitemapController::class, 'index']);
