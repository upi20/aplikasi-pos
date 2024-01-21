<?php
// ====================================================================================================================
// utility ============================================================================================================
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;

// ====================================================================================================================
// Admin ==============================================================================================================
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\VistorController;
use App\Http\Controllers\Admin\ExportDataHistoryController;
use App\Http\Controllers\Admin\PesertaController;

// Team =============================================================================================================
use App\Http\Controllers\Admin\Team\TeamController;

// Produk =============================================================================================================
use App\Http\Controllers\Admin\Produk\MarketplaceController;

// Artikel ============================================================================================================
use App\Http\Controllers\Admin\Artikel\ArtikelController;
use App\Http\Controllers\Admin\Artikel\KategoriController;
use App\Http\Controllers\Admin\Artikel\TagController;

// Contact ============================================================================================================
use App\Http\Controllers\Admin\Contact\FAQController;
use App\Http\Controllers\Admin\Contact\ListContactController;
use App\Http\Controllers\Admin\Contact\MessageController;

// User Access ========================================================================================================
use App\Http\Controllers\Admin\UserAccess\PermissionController;
use App\Http\Controllers\Admin\UserAccess\RoleController;

// Menu ===============================================================================================================
use App\Http\Controllers\Admin\Menu\AdminController as MenuAdminController;
use App\Http\Controllers\Admin\Menu\FrontendController as MenuFrontendController;

// Pendaftaran ========================================================================================================
use App\Http\Controllers\Admin\Pendaftaran\GFormController;

// Setting ============================================================================================================
use App\Http\Controllers\Admin\Setting\AdminController;
use App\Http\Controllers\Admin\Setting\FrontController;
use App\Http\Controllers\Admin\Setting\HomeController;
use App\Http\Controllers\Admin\Setting\HomeSliderController;
use App\Http\Controllers\Admin\Setting\VisiMisiController;

// Utility ============================================================================================================
use App\Http\Controllers\Admin\Utility\HariBesarNasionalController;
use App\Http\Controllers\Admin\Utility\NotifAdminAtasController;
use App\Http\Controllers\Admin\Utility\NotifDepanAtasController;

// Produk ============================================================================================================
use App\Http\Controllers\Admin\Produk\KategoriController as ProdukKategoriController;
use App\Http\Controllers\Admin\Produk\ProdukController;

// Home ===============================================================================================================
use App\Http\Controllers\Admin\Home\KataKataController;
use App\Http\Controllers\Admin\Home\PengurusController;
use App\Http\Controllers\Admin\Home\ProgramPembelajaranController;
use App\Http\Controllers\Admin\Home\TestimonialController;
use App\Http\Controllers\Admin\Home\ContributionController;

use App\Http\Controllers\Admin\Home\JourneyController;
use App\Http\Controllers\Admin\Home\JourneyItemController;
use App\Http\Controllers\Admin\Home\NetworkController;
use App\Http\Controllers\Admin\Home\ServiceItemController;
use App\Http\Controllers\Admin\Home\SupportController;
use App\Http\Controllers\Admin\Home\PathnerController;
use App\Http\Controllers\Admin\Home\PathnerKateogriController;

// Product ============================================================================================================
use App\Http\Controllers\Admin\Product\SolutionController;
use App\Http\Controllers\Admin\Product\SolutionItemController;

// Portfolio ==========================================================================================================
use App\Http\Controllers\Admin\Portfolio\KategoriController as PortfolioKategoriController;
use App\Http\Controllers\Admin\Portfolio\PortfolioController;
use App\Http\Controllers\Admin\Portfolio\SubKategoriController as PortfolioSubKategoriController;
// ====================================================================================================================

// Address ============================================================================================================
use App\Http\Controllers\Admin\Address\ProvinceController;
use App\Http\Controllers\Admin\Address\RegencieController;
use App\Http\Controllers\Admin\Address\DistrictController;
use App\Http\Controllers\Admin\Address\VillageController;

// Bussiness Matching =================================================================================================
use App\Http\Controllers\Admin\BusinessMatching\TenantController;
use App\Http\Controllers\Admin\BusinessMatching\PengunjungController;
use App\Http\Controllers\Admin\BusinessMatching\NilaiController as BusinessMatchingNilaiController;
use App\Http\Controllers\Admin\BusinessMatching\SettingController;
use App\Http\Controllers\Admin\FooterLinkListController;
use App\Http\Controllers\Admin\Industry\IndustryController;
// Latsar =============================================================================================================
use App\Http\Controllers\Admin\Latsar\LatsarController;
use App\Http\Controllers\Admin\Latsar\NilaiController;
use App\Http\Controllers\Admin\Latsar\PendaftaranController as LatsarPendaftaranController;
use App\Http\Controllers\Admin\Latsar\PesertaController as LatsarPesertaController;
use App\Http\Controllers\Admin\Latsar\SettingController as LatsarSettingController;

// Latsar Absensi =====================================================================================================
use App\Http\Controllers\Admin\Latsar\Absensi\RuleController;
use App\Http\Controllers\Admin\Latsar\Absensi\KegiatanController;
use App\Http\Controllers\Admin\Latsar\Absensi\PesertaController as AbsensiPesertaController;

// Latsar BudiPekerti =================================================================================================
use App\Http\Controllers\Admin\Latsar\BudiPekerti\KegiatanController as BudiPekertiKegiatanController;
use App\Http\Controllers\Admin\Latsar\BudiPekerti\PesertaController as BudiPekertiPesertaController;
use App\Http\Controllers\Admin\Latsar\Keaktifan\KegiatanController as KeaktifanKegiatanController;
use App\Http\Controllers\Admin\Latsar\Keaktifan\PesertaController as KeaktifanPesertaController;

// Latsar Kuis ========================================================================================================
use App\Http\Controllers\Admin\Latsar\Kuis\DisplayController;
use App\Http\Controllers\Admin\Latsar\Kuis\KegiatanController as KuisKegiatanController;
use App\Http\Controllers\Admin\Latsar\Kuis\PesertaController as KuisPesertaController;
use App\Http\Controllers\Admin\Latsar\Kuis\SoalController;

// Latsar Kurasi ======================================================================================================
use App\Http\Controllers\Admin\Latsar\Kurasi\Tahapan1Controller;
use App\Http\Controllers\Admin\Latsar\Kurasi\Tahapan2Controller;

// Latsar Sertifikat ==================================================================================================
use App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta\ModulController;
use App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta\ModulDetailController;
use App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta\PesertaController as SertifikatPesertaController;
use App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta\SertifikatController;

// Latsar Survey ======================================================================================================
use App\Http\Controllers\Admin\Latsar\Survey\KegiatanController as SurveyKegiatanController;
use App\Http\Controllers\Admin\Latsar\Survey\PertanyaanController as SurveyPertanyaanController;
use App\Http\Controllers\Admin\Latsar\Survey\PesertaController as SurveyPesertaController;

// Latsar Tugas =======================================================================================================
use App\Http\Controllers\Admin\Latsar\Tugas\KegiatanController as TugasKegiatanController;
use App\Http\Controllers\Admin\Latsar\Tugas\PenilaianController;

// Latsar Seting ======================================================================================================
use App\Http\Controllers\Admin\Setting\VersioningController;
use App\Http\Controllers\Admin\Setting\WhatsappBrodcastController;

// Latsar Lainnya =====================================================================================================
use App\Http\Controllers\Admin\Survey\LatsarController as SurveyLatsarController;
use App\Http\Controllers\Admin\Latsar\SPKController;
use App\Http\Controllers\Admin\Product\AvailableForController;
use App\Http\Controllers\Admin\Product\ContractManagementController;
use App\Http\Controllers\Admin\Product\HeadcountManagementController;
use App\Http\Controllers\Admin\Product\HeroController as ProductHeroController;
use App\Http\Controllers\Admin\Product\MethodologyController;
use App\Http\Controllers\Admin\Product\PayrollManagementController;
use App\Http\Controllers\Admin\Product\RecruitmentProcessController;
use App\Http\Controllers\Admin\Product\ToolsController;
use App\Http\Controllers\Admin\Register\RegisterController;
use App\Http\Controllers\Admin\Team\KateogriController;
use App\Http\Controllers\Admin\TNC\TNCController;

// Landing Page =======================================================================================================
use App\Http\Controllers\Admin\LandingPage\ArticleController;
use App\Http\Controllers\Admin\LandingPage\ServiceController;
use App\Http\Controllers\Admin\LandingPage\ClientController;
use App\Http\Controllers\Admin\LandingPage\ClientProjectController;
use App\Http\Controllers\Admin\LandingPage\HeroController;
use App\Http\Controllers\Admin\LandingPage\AboutController;
use App\Http\Controllers\Admin\LandingPage\ContactController;

// ====================================================================================================================
// ====================================================================================================================


Route::get('/', fn () => Redirect::route('admin.dashboard'));

$name = 'admin';
$prefix = 'dashboard';
Route::prefix($prefix)->controller(DashboardController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.dashboard
    Route::get('/', 'index')->name($name);
    Route::get('/vistor_counter', 'vistor_counter')->name("$name.vistor_counter");
    Route::get('/ulang_tahun', 'ulang_tahun')->name("$name.ulang_tahun");
    Route::get('/hbn', 'hbn')->name("$name.hbn");
})->middleware("permission:$name.$prefix");

$prefix = 'user';
Route::prefix($prefix)->controller(UserController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.user
    Route::get('/', 'index')->name($name)->middleware("permission:$name");
    Route::get('/excel', 'excel')->name("$name.excel")->middleware("permission:$name.excel");

    Route::post('/', 'store')->name("$name.store")->middleware("permission:$name.insert");
    Route::get('/{id}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");

    Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
    Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
});

$prefix = "profile";
Route::prefix($prefix)->controller(UserController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.profile
    Route::get('/', 'profile')->name($name)->middleware("permission:$name");
    Route::post('/save', 'save_profile')->name("$name.save")->middleware("permission:$name.save");
    Route::post('/save/password', 'save_password')->name("$name.password.save")->middleware("permission:$name.password.save");
});

$prefix = 'vistor';
Route::prefix($prefix)->controller(VistorController::class)->group(function () use ($prefix, $name) {
    $name = "$name.$prefix"; // admin.vistor
    Route::get('/', 'index')->name($name)->middleware("permission:$name");
    Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name");
    Route::get('/refresh_detail_ip', 'refresh_detail_ip')->name("$name.refresh_detail_ip")->middleware("permission:$name");
});

$prefix = "password";
Route::prefix($prefix)->controller(UserController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.password
    Route::get('/', 'change_password')->name($name)->middleware("permission:$name");
    Route::post('/save', 'save_password')->name("$name.save")->middleware("permission:$name.save");
});

$prefix = 'artikel';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.artikel

    $prefix = 'data';
    Route::prefix($prefix)->controller(ArtikelController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.artikel.data
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/add', 'add')->name("$name.add")->middleware("permission:$name.insert");
        Route::get('/edit/{artikel}', 'edit')->name("$name.edit")->middleware("permission:$name.update");

        Route::any('/delete/{artikel}', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::any('/insert', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::any('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'kategori';
    Route::prefix($prefix)->controller(KategoriController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; //admin.artikel.kategori
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/select2', 'select2')->name("$name.select2")->middleware("permission:$name");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'tag';
    Route::prefix($prefix)->controller(TagController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.artikel.tag
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/select2', 'select2')->name("$name.select2")->middleware("permission:$name");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });
});

$prefix = 'social_media';
Route::prefix($prefix)->controller(SocialMediaController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.social_media
    Route::get('/', 'index')->name($name)->middleware("permission:$name");
    Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
    Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
    Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
    Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
    Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
    Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
});

$prefix = 'footer_link_list';
Route::prefix($prefix)->controller(FooterLinkListController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.footer_link_list
    Route::get('/', 'index')->name($name)->middleware("permission:$name");
    Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
    Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
    Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
    Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
    Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
    Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
});

$prefix = 'home';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.home

    $prefix = 'hero';
    Route::prefix($prefix)->controller(HeroController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.home.hero
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/update/intro', 'update_intro')->name("$name.update.intro")->middleware("permission:$name.update.intro");
    });

    $prefix = 'support';
    Route::prefix($prefix)->controller(SupportController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.home.support
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'network';
    Route::prefix($prefix)->controller(NetworkController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.home.network
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'service';
    Route::prefix($prefix)->group(function () use ($name, $prefix) {

        $name = "$name.$prefix"; // admin.home.service
        Route::controller(ServiceController::class)->group(function () use ($name) {
            Route::get('/', 'index')->name($name)->middleware("permission:$name");
            Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
            Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
            Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
            Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
            Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
            Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
            Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        });
    });

    $prefix = 'testimonial';
    Route::prefix($prefix)->controller(TestimonialController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.home.testimonial
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'client';
    Route::prefix($prefix)->controller(ClientController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.home.client
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'journey';
    Route::prefix($prefix)->group(function () use ($name, $prefix) {

        $name = "$name.$prefix"; // admin.home.journey
        Route::controller(JourneyController::class)->group(function () use ($name) {
            Route::get('/', 'index')->name($name)->middleware("permission:$name");
            Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
            Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
            Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
            Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
            Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
            Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
            Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        });

        // item
        $prefix = 'item';
        Route::prefix($prefix)->controller(JourneyItemController::class)->group(function () use ($name, $prefix) {
            $name = "$name.$prefix"; // admin.home.journey.item
            Route::get('/datatable', 'datatable')->name("$name.datatable")->middleware("permission:$name");
            Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
            Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
            Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
            Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
            Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
            Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
            Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
            Route::get('/{journey:slug}', 'index')->name($name)->middleware("permission:$name");
        });
    });

    $prefix = 'contribution';
    Route::prefix($prefix)->controller(ContributionController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.home.contribution
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});

$prefix = 'product';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.product

    $prefix = 'hero';
    Route::prefix($prefix)->controller(ProductHeroController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.hero
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/update/intro', 'update_intro')->name("$name.update.intro")->middleware("permission:$name.update.intro");
    });

    $prefix = 'recruitment_process';
    Route::prefix($prefix)->controller(RecruitmentProcessController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.recruitment_process
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'methodology';
    Route::prefix($prefix)->controller(MethodologyController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.methodology
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'tools';
    Route::prefix($prefix)->controller(ToolsController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.tools
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'contract_management';
    Route::prefix($prefix)->controller(ContractManagementController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.contract_management
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'available_for';
    Route::prefix($prefix)->controller(AvailableForController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.available_for
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'headcount_management';
    Route::prefix($prefix)->controller(HeadcountManagementController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.headcount_management
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'payroll_management';
    Route::prefix($prefix)->controller(PayrollManagementController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.payroll_management
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'solution';
    Route::prefix($prefix)->controller(SolutionController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.product.solution
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});

$prefix = 'industry';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.industry

    $prefix = 'industry';
    Route::prefix($prefix)->controller(IndustryController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.industry.industry
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});

$prefix = 'opportunity';
Route::prefix($prefix)->controller(RegisterController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.opportunity
    Route::get('/', 'index')->name($name)->middleware("permission:$name");
    Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
});

$prefix = 'team';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.team
    Route::controller(KateogriController::class)->group(function () use ($name) {
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'detail';
    Route::prefix($prefix)->controller(TeamController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.team.detail
        Route::get('/tim--akselerasi', 'akselerasi')->name("$name.akselerasi")->middleware("permission:$name");
        Route::get('/datatable', 'datatable')->name("$name.datatable")->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::get('/{kategori:slug}', 'index')->name($name)->middleware("permission:$name");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});

$prefix = 'tnc';
Route::prefix($prefix)->controller(TNCController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.tnc
    Route::get('/', 'index')->name($name)->middleware("permission:$name");
    Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
});




// Landing Page ======================================================================================
$prefix = 'landing_page';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.landing_page

    $prefix = 'home';
    Route::prefix($prefix)->controller(HeroController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.home
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'about';
    Route::prefix($prefix)->controller(AboutController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.about
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'service';
    Route::prefix($prefix)->controller(ServiceController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.service
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'client';
    Route::prefix($prefix)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.client
        Route::controller(ClientController::class)->group(function () use ($name) {
            Route::get('/', 'index')->name($name)->middleware("permission:$name");
            Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
            Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
            Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
            Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
            Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
            Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
            Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        });

        $prefix = 'project';
        Route::prefix($prefix)->controller(ClientProjectController::class)->group(function () use ($name, $prefix) {
            $name = "$name.$prefix"; // admin.landing_page.client.project
            Route::get('/datatable', 'datatable')->name("$name.datatable")->middleware("permission:$name.datatable");
            Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
            Route::get('/', 'index')->name($name)->middleware("permission:$name");
            Route::get('/{client:slug}', 'index')->name($name)->middleware("permission:$name");
            Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
            Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
            Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
            Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
            Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
            Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        });
    });

    $prefix = 'article';
    Route::prefix($prefix)->controller(ArticleController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.article
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'contact';
    Route::prefix($prefix)->controller(ContactController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.contact
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update_cta', 'update_cta')->name("$name.update_cta")->middleware("permission:$name.update_cta");
        Route::post('/update_footer', 'update_footer')->name("$name.update_footer")->middleware("permission:$name.update_cta");
    });
});


$prefix = 'utility';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.utility
    $prefix = 'notif_depan_atas';
    Route::prefix($prefix)->controller(NotifDepanAtasController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.utility.notif_depan_atas
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'notif_admin_atas';
    Route::prefix($prefix)->controller(NotifAdminAtasController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.utility.notif_admin_atas
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'hari_besar_nasional';
    Route::prefix($prefix)->controller(HariBesarNasionalController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.utility.hari_besar_nasional
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::get('/list_error', 'list_error')->name("$name.list_error")->middleware("permission:$name");
    });
});

$prefix = 'user_access';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.user_access

    $prefix = 'permission';
    Route::prefix($prefix)->controller(PermissionController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.user_access.permission
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/', 'store')->name("$name.store")->middleware("permission:$name.insert");
        Route::get('/{id}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'role';
    Route::prefix($prefix)->controller(RoleController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.user_access.role
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/create', 'create')->name("$name.create")->middleware("permission:$name.insert");
        Route::get('/edit/{model}', 'edit')->name("$name.edit")->middleware("permission:$name.update");
        Route::post('/', 'store')->name("$name.store")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{id}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});

$prefix = 'menu';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.menu

    $prefix = 'admin';
    Route::prefix($prefix)->controller(MenuAdminController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.menu.admin
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/save', 'save')->name("$name.save")->middleware("permission:$name.save");

        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");

        Route::get('/list', 'list')->name("$name.list")->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::get('/parent_list', 'parent_list')->name("$name.parent_list")->middleware("permission:$name");
    });

    $prefix = 'frontend';
    Route::prefix($prefix)->controller(MenuFrontendController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.menu.frontend
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/save', 'save')->name("$name.save")->middleware("permission:$name.save");

        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");

        Route::get('/list', 'list')->name("$name.list")->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::get('/parent_list', 'parent_list')->name("$name.parent_list")->middleware("permission:$name");
    });
});

$prefix = "setting";
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.setting

    $prefix = 'admin';
    $name_ = "$name.$prefix"; // admin.setting.admin
    Route::prefix($prefix)->controller(AdminController::class)->group(function () use ($name_) {
        Route::get('/', 'index')->name($name_);
        Route::post('/save/app', 'save_app')->name("$name_.save.app");
        Route::post('/save/meta', 'save_meta')->name("$name_.save.meta");

        Route::get('/meta', 'meta_list')->name("$name_.meta");
        Route::post('/meta/insert', 'meta_insert')->name("$name_.meta.insert");
        Route::post('/meta/update', 'meta_update')->name("$name_.meta.update");
        Route::get('/meta/delete', 'meta_delete')->name("$name_.meta.delete");
    })->middleware("permission:$name_");

    $prefix = 'front';
    $name_ = "$name.$prefix"; // admin.setting.front
    Route::prefix($prefix)->controller(FrontController::class)->group(function () use ($name_) {
        Route::get('/', 'index')->name($name_);
        Route::post('/save/app', 'save_app')->name("$name_.save.app");
        Route::post('/save/meta', 'save_meta')->name("$name_.save.meta");

        Route::get('/meta', 'meta_list')->name("$name_.meta");
        Route::post('/meta/insert', 'meta_insert')->name("$name_.meta.insert");
        Route::post('/meta/update', 'meta_update')->name("$name_.meta.update");
        Route::get('/meta/delete', 'meta_delete')->name("$name_.meta.delete");
    })->middleware("permission:$name_");

    $prefix = 'home';
    $name_ = "$name.$prefix"; // admin.setting.home
    Route::prefix($prefix)->controller(HomeController::class)->group(function () use ($name_) {
        Route::get('/', 'index')->name($name_);

        // save
        $method = 'hero';
        Route::post("/$method", $method)->name("$name_.$method");

        $method = 'galeri';
        Route::post("/$method", $method)->name("$name_.$method");

        $method = 'artikel';
        Route::post("/$method", $method)->name("$name_.$method");
    })->middleware("permission:$name_");

    $prefix = 'home_slider';
    Route::prefix($prefix)->controller(HomeSliderController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.setting.home_slider
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/perbaiki_urutan', 'perbaiki_urutan')->name("$name.perbaiki_urutan")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'visi_misi';
    Route::prefix($prefix)->controller(VisiMisiController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.setting.visi_misi
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
    });

    $prefix = 'wa';
    Route::prefix($prefix)->controller(WhatsappBrodcastController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.setting.wa
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/send/{peserta:email}', 'send')->name("$name.send");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
    });

    $prefix = 'versioning';
    Route::prefix($prefix)->controller(VersioningController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.setting.versioning
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});

$prefix = 'kontak';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.kontak
    $prefix = 'faq';
    Route::prefix($prefix)->controller(FAQController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.kontak.faq
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
    });

    $prefix = 'list';
    Route::prefix($prefix)->controller(ListContactController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.kontak.list
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
    });

    $prefix = 'message';
    Route::prefix($prefix)->controller(MessageController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.kontak.message
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/setting', 'setting')->name("$name.setting")->middleware("permission:$name.setting");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});
