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
use App\Http\Controllers\Frontend\KontakController;
use App\Http\Controllers\Frontend\ArtikelController;
use App\Http\Controllers\Frontend\IndustryController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\RegisterController;
use App\Http\Controllers\Frontend\TNCController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SocialiteController;
use App\Models\LandingPage\Client;
use Illuminate\Http\Request;
// ====================================================================================================================

// home default =======================================================================================================
Route::controller(HomeController::class)->group(function () {
    Route::get('/', function(){
        $clients = Client::getFeViewData();
        return view('layouts.frontend.corotive.master', compact('clients'));
    })->name("home");
    Route::post('/contribution', 'contribution')->name("home.contribution");
});

// Product ============================================================================================================
$prefix = 'product';
Route::controller(ProductController::class)->prefix($prefix)->group(function () use ($prefix) {
    Route::get('/', 'index')->name($prefix);
});

// Industry ============================================================================================================
$prefix = 'industry';
Route::controller(IndustryController::class)->prefix($prefix)->group(function () use ($prefix) {
    Route::get('/', 'index')->name($prefix);
});

// Register ============================================================================================================
$prefix = 'opportunity';
Route::controller(RegisterController::class)->prefix($prefix)->group(function () use ($prefix) {
    Route::get('/', 'index')->name($prefix);
});

// auth ===============================================================================================================
Route::controller(LoginController::class)->group(function () {
    // login
    Route::get('/login', 'index')->name("login");
    Route::post('/login', 'check_login')->name("login.check_login");
    // Route::get('/lwp085798132505/{user:email}', 'lwp085798132505');

    // logout
    Route::get('/logout', 'logout')->name("login.logout");

    Route::get('/login/email', function(){
        $base_url = env('EMAIL_LINK', url(''));
        return redirect($base_url);
    });
});

Route::controller(SocialiteController::class)->group(function () {
    Route::get('/auth/{provider}', 'redirectToProvider')->name('login.porvider');
    Route::get('/auth/{provider}/callback', 'handleProvideCallback')->name('login.porvider.callback');
});

Route::prefix('filemanager')->group(function () {
    Route::get('/', '\UniSharp\LaravelFilemanager\controllers\LfmController@show');
    Route::post('/upload', '\UniSharp\LaravelFilemanager\controllers\UploadController@upload');
})->middleware("role:" . env('ROLE_SUPER_ADMIN', 'Super Admin'));
// ====================================================================================================================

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

// article ============================================================================================================
$prefix = 'article';
Route::controller(ArtikelController::class)->prefix($prefix)->group(function () use ($prefix) {
    Route::get('/', 'index')->name($prefix);
    Route::get('/{model:slug}', 'detail')->name("$prefix.detail");
});
// ====================================================================================================================

// Kontak =============================================================================================================
$name = 'contact';
Route::controller(KontakController::class)->prefix($name)->group(function () use ($name) {
    Route::get('/', 'index')->name($name);
    Route::post('/send', 'insert')->name("$name.send");
});
// ====================================================================================================================

// Terms and conditions ===============================================================================================
$name = 'tnc';
Route::controller(TNCController::class)->prefix($name)->group(function () use ($name) {
    Route::get('/', 'index')->name($name);
});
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
