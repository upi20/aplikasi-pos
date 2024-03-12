<?php
// ====================================================================================================================
// utility ============================================================================================================
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;

// ====================================================================================================================
// Admin ==============================================================================================================
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VistorController;

// User Access ========================================================================================================
use App\Http\Controllers\Admin\UserAccess\PermissionController;
use App\Http\Controllers\Admin\UserAccess\RoleController;

// Menu ===============================================================================================================
use App\Http\Controllers\Admin\Menu\AdminController as MenuAdminController;
use App\Http\Controllers\Admin\Menu\FrontendController as MenuFrontendController;

// Setting ============================================================================================================
use App\Http\Controllers\Admin\Setting\AdminController;
use App\Http\Controllers\Admin\Setting\FrontController;

// Utility ============================================================================================================
use App\Http\Controllers\Admin\Utility\NotifAdminAtasController;
use App\Http\Controllers\Admin\Utility\NotifDepanAtasController;

// Landing Page =======================================================================================================
use App\Http\Controllers\Admin\LandingPage\ArticleController;
use App\Http\Controllers\Admin\LandingPage\ServiceController;
use App\Http\Controllers\Admin\LandingPage\ClientController;
use App\Http\Controllers\Admin\LandingPage\ClientProjectController;
use App\Http\Controllers\Admin\LandingPage\HeroController;
use App\Http\Controllers\Admin\LandingPage\AboutController;
use App\Http\Controllers\Admin\LandingPage\ClientGaleryController;
use App\Http\Controllers\Admin\LandingPage\ContactController;
use App\Http\Controllers\Admin\LandingPage\FormController;

// ====================================================================================================================
// ====================================================================================================================


Route::get('/', fn () => Redirect::route('admin.dashboard'));

$name = 'admin';
$prefix = 'dashboard';
Route::prefix($prefix)->controller(DashboardController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.dashboard
    Route::get('/', 'index')->name($name);
    Route::get('/vistor_counter', 'vistor_counter')->name("$name.vistor_counter");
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

        $prefix = 'galery';
        Route::prefix($prefix)->controller(ClientGaleryController::class)->group(function () use ($name, $prefix) {
            $name = "$name.$prefix"; // admin.landing_page.client.galery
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

    $prefix = 'form';
    Route::prefix($prefix)->controller(FormController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.landing_page.form
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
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
});