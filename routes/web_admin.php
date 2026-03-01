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

// POS ================================================================================================================
use App\Http\Controllers\Admin\Pos\CategoryController as PosCategoryController;
use App\Http\Controllers\Admin\Pos\ProductController as PosProductController;
use App\Http\Controllers\Admin\Pos\CustomerController as PosCustomerController;
use App\Http\Controllers\Admin\Pos\PosController;
use App\Http\Controllers\Admin\Pos\SupplierController as PosSupplierController;
use App\Http\Controllers\Admin\Pos\InvoiceController as PosInvoiceController;
use App\Http\Controllers\Admin\Pos\StockMovementController as PosStockMovementController;
use App\Http\Controllers\Admin\Pos\StockOpnameController as PosStockOpnameController;
use App\Http\Controllers\Admin\Pos\StockAdjustmentController as PosStockAdjustmentController;
use App\Http\Controllers\Admin\Pos\ReceivingController as PosReceivingController;
use App\Http\Controllers\Admin\Pos\ReportController as PosReportController;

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
    Route::get('/pos_stats', 'pos_stats')->name("$name.pos_stats");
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

// Two Factor Authentication =========================================================================
use App\Http\Controllers\Admin\TwoFactorController;
$prefix = "two-factor";
Route::prefix($prefix)->controller(TwoFactorController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.two-factor
    Route::get('/', 'index')->name($name);
    Route::post('/enable', 'enable')->name("$name.enable");
    Route::post('/confirm', 'confirm')->name("$name.confirm");
    Route::delete('/disable', 'disable')->name("$name.disable");
    Route::post('/recovery-codes', 'regenerateRecoveryCodes')->name("$name.recovery-codes");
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

// POS ===============================================================================================
$prefix = 'pos';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.pos

    $prefix = 'category';
    Route::prefix($prefix)->controller(PosCategoryController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.category
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'product';
    Route::prefix($prefix)->controller(PosProductController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.product
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'customer';
    Route::prefix($prefix)->controller(PosCustomerController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.customer
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'supplier';
    Route::prefix($prefix)->controller(PosSupplierController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.supplier
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });

    $prefix = 'cashier';
    Route::prefix($prefix)->controller(PosController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.cashier
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/search-product', 'searchProduct')->name("$name.search_product")->middleware("permission:$name");
        Route::post('/checkout', 'checkout')->name("$name.checkout")->middleware("permission:$name.checkout");
    });

    $prefix = 'invoice';
    Route::prefix($prefix)->controller(PosInvoiceController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.invoice
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/show', 'show')->name("$name.show")->middleware("permission:$name");
        Route::get('/{invoice}/print', 'print')->name("$name.print")->middleware("permission:$name");
        Route::post('/void', 'void')->name("$name.void")->middleware("permission:$name.void");
    });

    $prefix = 'stock-movement';
    Route::prefix($prefix)->controller(PosStockMovementController::class)->group(function () use ($name, $prefix) {
        $name = "$name.stock-movement"; // admin.pos.stock-movement
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
    });

    $prefix = 'stock-opname';
    Route::prefix($prefix)->controller(PosStockOpnameController::class)->group(function () use ($name, $prefix) {
        $name = "$name.stock-opname"; // admin.pos.stock-opname
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/', 'store')->name("$name.store")->middleware("permission:$name.store");
        Route::get('/show', 'show')->name("$name.show")->middleware("permission:$name");
        Route::post('/items', 'updateItems')->name("$name.items")->middleware("permission:$name.items");
        Route::post('/submit', 'submit')->name("$name.submit")->middleware("permission:$name.submit");
        Route::post('/approve', 'approve')->name("$name.approve")->middleware("permission:$name.approve");
        Route::post('/cancel', 'cancel')->name("$name.cancel")->middleware("permission:$name.cancel");
    });

    $prefix = 'stock-adjustment';
    Route::prefix($prefix)->controller(PosStockAdjustmentController::class)->group(function () use ($name, $prefix) {
        $name = "$name.stock-adjustment"; // admin.pos.stock-adjustment
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/', 'store')->name("$name.store")->middleware("permission:$name.store");
        Route::get('/show', 'show')->name("$name.show")->middleware("permission:$name");
        Route::post('/items', 'updateItems')->name("$name.items")->middleware("permission:$name.items");
        Route::post('/submit', 'submit')->name("$name.submit")->middleware("permission:$name.submit");
        Route::post('/cancel', 'cancel')->name("$name.cancel")->middleware("permission:$name.cancel");
    });

    $prefix = 'receiving';
    Route::prefix($prefix)->controller(PosReceivingController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.receiving
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::post('/', 'store')->name("$name.store")->middleware("permission:$name.store");
        Route::get('/show', 'show')->name("$name.show")->middleware("permission:$name");
        Route::post('/items', 'updateItems')->name("$name.items")->middleware("permission:$name.items");
        Route::post('/submit', 'submit')->name("$name.submit")->middleware("permission:$name.submit");
        Route::post('/cancel', 'cancel')->name("$name.cancel")->middleware("permission:$name.cancel");
    });

    $prefix = 'report';
    Route::prefix($prefix)->controller(PosReportController::class)->group(function () use ($name, $prefix) {
        $name = "$name.$prefix"; // admin.pos.report
        Route::get('/sales-summary', 'salesSummary')->name("$name.sales-summary")->middleware("permission:$name.sales-summary");
        Route::get('/sales-detail', 'salesDetail')->name("$name.sales-detail")->middleware("permission:$name.sales-detail");
        Route::get('/top-items', 'topItems')->name("$name.top-items")->middleware("permission:$name.top-items");
        Route::get('/stock', 'stock')->name("$name.stock")->middleware("permission:$name.stock");
        Route::get('/stock-adjustment', 'stockAdjustment')->name("$name.stock-adjustment")->middleware("permission:$name.stock-adjustment");
    });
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
