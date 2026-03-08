<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ControllerController;
use App\Http\Controllers\PanierController;



/*
|--------------------------------------------------------------------------
| Web Routes - Tolou Diapy
|--------------------------------------------------------------------------
*/
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// --- LE CÔTÉ CLIENT (Vitrine) ---
// --- LE CÔTÉ CLIENT (Vitrine) dans routes/web.php ---
Route::get('/', [ProduitController::class, 'vitrine'])->name('vitrine');

// Retirez le "vitrine." devant les noms pour correspondre à votre Navbar
Route::get('/boutique', [ProduitController::class, 'boutique'])->name('boutique');
Route::get('/agriculture', [ProduitController::class, 'agriculture'])->name('agriculture');
Route::get('/elevage', [ProduitController::class, 'elevage'])->name('elevage');
Route::get('/contact', function () {
    return view('pages.vitrine.contact');
})->name('contact');

// --- PANIER ---
Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::post('/panier/ajouter/{produit}', [PanierController::class, 'store'])->name('panier.store');
Route::patch('/panier/modifier/{id}', [PanierController::class, 'update'])->name('panier.update');
Route::delete('/panier/supprimer/{id}', [PanierController::class, 'destroy'])->name('panier.destroy');
Route::delete('/panier/vider', [PanierController::class, 'clear'])->name('panier.clear');
Route::get('/panier/count', [PanierController::class, 'count'])->name('panier.count');

// --- LE CÔTÉ ADMIN (Sécurisé par Auth) ---
// Note : L'URL sera http://tonsite.com/admin/dashboard
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // CORRECTION : Appel direct de la méthode 'dashboard' du controller
    // Cela permet de récupérer les $stats (ventes, clients, etc.)

    // Gestion des Produits (Index, Create, Store, Edit, Update, Destroy)
    Route::resource('produits', ProduitController::class);

    // Gestion des Catégories
    Route::resource('categories', CategorieController::class);


});

// Authentification (Breeze / Jetstream)
require __DIR__.'/auth.php';
