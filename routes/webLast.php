<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\Profilcontroller;
use App\Http\Controllers\ProductController as PublicProductController;
use App\Http\Controllers\Vendor\StoreController;
use App\Http\Controllers\Vendor\KycController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Admin\KycReviewController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::get('/', [MainController::class, 'Home'])->name('Home');
Route::get('/tarifs', [MainController::class, 'tarifs'])->name('tarifs');
Route::get('/services', [MainController::class, 'services'])->name('services');
Route::get('/propos', [MainController::class, 'propos'])->name('propos');



Route::middleware('auth')->group(function () {
    Route::get('/profil',                                   [Profilcontroller::class, 'show'])->name('Profil');
    Route::patch('/profil',                                 [Profilcontroller::class, 'update'])->name('profil.update');
    Route::post('/profil/avatar',                           [Profilcontroller::class, 'updateAvatar'])->name('profil.avatar');
    Route::put('/profil/password',                          [Profilcontroller::class, 'updatePassword'])->name('profil.password');
    Route::post('/profil/addresses',                        [Profilcontroller::class, 'storeAddress'])->name('profil.addresses.store');
    Route::put('/profil/addresses/{address}',               [Profilcontroller::class, 'updateAddress'])->name('profil.addresses.update');
    Route::delete('/profil/addresses/{address}',            [Profilcontroller::class, 'destroyAddress'])->name('profil.addresses.destroy');
    Route::post('/profil/addresses/{address}/default',      [Profilcontroller::class, 'setDefaultAddress'])->name('profil.addresses.default');
    Route::post('/profil/2fa/enable',                       [Profilcontroller::class, 'enableTwoFactor'])->name('profil.2fa.enable');
    Route::post('/profil/2fa/confirm',                      [Profilcontroller::class, 'confirmTwoFactor'])->name('profil.2fa.confirm');
    Route::post('/profil/2fa/disable',                      [Profilcontroller::class, 'disableTwoFactor'])->name('profil.2fa.disable');
});




Route::get('/dashboard', function () {
    return Inertia::render('User');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/articles', function () {
    return Inertia::render('Articles');
})->name('Articles');

Route::get('/blog', function () {
    return Inertia::render('Blog');
})->name('Blog');
Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('Contact');

// Route::get('/loginme', function () {
//     return Inertia::render('Login');
// });
// Route::get('/register', function () {
//     return Inertia::render('Register');
// });
Route::get('/legales', function () {
    return Inertia::render('Legales');
})->name('legales');
Route::get('/panier', function () {
    return Inertia::render('Panier');
})->name('Panier');
Route::get('/recherches', function () {
    return Inertia::render('Recherches');
});


// Routes pour le compte utilisateur
// Route::get('/user', function () {
//     return Inertia::render('User');
// });
Route::get('/user/index', function () {
    return Inertia::render('User');
});

Route::get('/user/articles', function () {
    return Inertia::render('ArticlesUser');
})->name('ArticlesUser');

Route::get('/user/blog', function () {
    return Inertia::render('BlogUser');
})->name('BlogUser');
Route::get('/user/contact', function () {
    return Inertia::render('ContactUser');
})->name('ContactUser');

Route::get('/user/legales', function () {
    return Inertia::render('LegalesUser');
});
Route::get('/user/panier', function () {
    return Inertia::render('PanierUser');
});
Route::get('/user/recherches', function () {
    return Inertia::render('RecherchesUser');
});
Route::get('/user/mes-ventes', function () {
    return Inertia::render('MesVentes');
});
Route::get('/user/mes-commandes', function () {
    return Inertia::render('MesCommandes');
});
Route::get('/user/mes-articles', function () {
    return Inertia::render('MesArticles');
});
// Route::get('/user/profil', function () {
//     return Inertia::render('Profil');
// })->name('Profil');

// ─── Vendor : onboarding boutique ─────────────────────────────────────────
Route::middleware(['auth', 'verified'])->prefix('vendor')->name('vendor.')->group(function () {
    // Création boutique (accessible à tout utilisateur connecté)
    Route::get('store/create', [StoreController::class, 'create'])->name('store.create');
    Route::post('store',       [StoreController::class, 'store'])->name('store.store');

    // KYC (accessible aux vendors)
    Route::middleware('role:vendor')->group(function () {
        Route::get('kyc',  [KycController::class, 'show'])->name('kyc');
        Route::post('kyc', [KycController::class, 'submit'])->name('kyc.submit');

        // Édition boutique (avant KYC approuvé)
        Route::get('store/edit',    [StoreController::class, 'edit'])->name('store.edit');
        Route::patch('store',       [StoreController::class, 'update'])->name('store.update');
        Route::post('store/logo',   [StoreController::class, 'updateLogo'])->name('store.logo');
        Route::post('store/banner', [StoreController::class, 'updateBanner'])->name('store.banner');

        // Dashboard vendeur (KYC approuvé requis)
        Route::middleware('kyc.approved')->group(function () {
            Route::get('dashboard', [StoreController::class, 'dashboard'])->name('vendor.dashboard');

            // Products (vendor avec kyc approuvé)
            Route::get('products',                                    [VendorProductController::class, 'index'])->name('products.index');
            Route::get('products/create',                             [VendorProductController::class, 'create'])->name('products.create');
            Route::post('products',                                   [VendorProductController::class, 'store'])->name('products.store');
            Route::get('products/{product}/edit',                     [VendorProductController::class, 'edit'])->name('products.edit');
            Route::patch('products/{product}',                        [VendorProductController::class, 'update'])->name('products.update');
            Route::delete('products/{product}',                       [VendorProductController::class, 'destroy'])->name('products.destroy');
            Route::post('products/{product}/images',                  [VendorProductController::class, 'storeImage'])->name('products.images.store');
            Route::delete('products/{product}/images/{image}',        [VendorProductController::class, 'destroyImage'])->name('products.images.destroy');
            Route::post('products/{product}/images/{image}/cover',    [VendorProductController::class, 'setCoverImage'])->name('products.images.cover');
        });
    });
});

// ─── Admin : revue KYC & catégories ──────────────────────────────────────
Route::middleware(['auth', 'role:admin,moderator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('kyc',                           [KycReviewController::class, 'index'])->name('kyc.index');
    Route::get('kyc/{kyc}',                     [KycReviewController::class, 'show'])->name('kyc.show');
    Route::get('kyc/{kyc}/document/{type}',     [KycReviewController::class, 'document'])->name('kyc.document');
    Route::post('kyc/{kyc}/approve',            [KycReviewController::class, 'approve'])->name('kyc.approve');
    Route::post('kyc/{kyc}/reject',             [KycReviewController::class, 'reject'])->name('kyc.reject');

    // Categories
    Route::get('categories',                    [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('categories',                   [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::patch('categories/{category}',       [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}',      [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Admin dashboard
    Route::get('admin-dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
});

// ─── Catalogue public produits ────────────────────────────────────────────
Route::get('/produits',               [PublicProductController::class, 'index'])->name('products.index');
Route::get('/produits/{product:slug}',[PublicProductController::class, 'show'])->name('products.show');

require __DIR__.'/auth.php';
