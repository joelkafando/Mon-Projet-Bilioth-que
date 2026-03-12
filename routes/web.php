<?php

use Illuminate\Support\Facades\Route;

// Contrôleurs publics
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DigitalLoanController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LibraryInfoController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\BookReaderController;

// Contrôleurs Admin
use App\Http\Controllers\Admin\BookUploadController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Catalogue public
Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::get('/catalogue/{book}', [CatalogueController::class, 'show'])->name('catalogue.show');

// Catégories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Informations bibliothèque
Route::get('/library/info', [LibraryInfoController::class, 'index'])->name('library.info');

// Authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Mot de passe oublié
Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Profil
Route::get('/profile/change-password', [AuthController::class, 'showChangePasswordForm'])->name('profile.change-password');

/*
|--------------------------------------------------------------------------
| Routes Membres (connectés)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:member'])->group(function () {
    
    // =============================================
    // DASHBOARD & PROFIL
    // =============================================
    
    // Dashboard
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    
    // Profil
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');
    Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::get('/profile/change-password', [AuthController::class, 'showChangePasswordForm'])->name('profile.change-password');

    // =============================================
    // EMPRUNTS PHYSIQUES
    // =============================================
    
    // Liste des emprunts du membre
    Route::get('/my-loans', [LoanController::class, 'myLoans'])->name('member.loans');
    
    // Emprunter un livre
    Route::post('/catalogue/{book}/borrow', [LoanController::class, 'borrow'])->name('catalogue.borrow');
    
    // Prolonger un emprunt
    Route::post('/loans/{loan}/extend', [LoanController::class, 'extend'])->name('loans.extend');
    
    // Annuler un emprunt (retour anticipé)
    Route::post('/loans/{loan}/cancel', [LoanController::class, 'cancel'])->name('loans.cancel');

    // =============================================
    // EMPRUNTS NUMÉRIQUES
    // =============================================
    
    // Liste des emprunts numériques
    Route::get('/my-digital-loans', [DigitalLoanController::class, 'myLoans'])->name('member.digital-loans');
    
    // Emprunter un livre numérique
    Route::post('/catalogue/{book}/borrow-digital', [DigitalLoanController::class, 'borrow'])->name('catalogue.borrow-digital');
    
    // Lire un livre numérique
    Route::get('/catalogue/{book}/read', [DigitalLoanController::class, 'read'])->name('catalogue.read');

    // =============================================
    // RÉSERVATIONS
    // =============================================
    
    // Liste des réservations
    Route::get('/my-reservations', [ReservationController::class, 'myReservations'])->name('member.reservations');
    
    // Réserver un livre
    Route::post('/catalogue/{book}/reserve', [ReservationController::class, 'store'])->name('catalogue.reserve');
    
    // Annuler une réservation
    Route::delete('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // =============================================
    // FAVORIS
    // =============================================
    
    // Liste des favoris
    Route::get('/my-favorites', [FavoriteController::class, 'myFavorites'])->name('member.favorites');
    
    // Ajouter/Retirer des favoris
    Route::post('/catalogue/{book}/favorite', [FavoriteController::class, 'toggle'])->name('catalogue.favorite');
    
    // Supprimer un favori
    Route::delete('/favorites/{favorite}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

    // =============================================
    // LECTURE SÉCURISÉE
    // =============================================
    
    // Lecteur de livre numérique
    Route::get('/reader/{book}', [BookReaderController::class, 'read'])->name('reader.show');
    
    // Streaming sécurisé du PDF (avec token signé)
    Route::get('/reader/{book}/stream/{token}', [BookReaderController::class, 'stream'])
        ->name('book.stream')
        ->middleware('signed');

    // Dans routes/web.php, à l'intérieur du groupe membre connecté (auth:member)

Route::middleware(['auth:member'])->group(function () {
    
    // ... vos autres routes membres ...
    
    // Routes pour les emprunts numériques - TOUTES groupées sous 'digital'
    Route::prefix('digital')->name('digital.')->group(function () {
        
        // Lire un livre (affiche la page de lecture)
        Route::get('/read/{token}', [DigitalLoanController::class, 'read'])->name('read');
        
        // Télécharger un livre
        Route::get('/download/{token}', [DigitalLoanController::class, 'download'])->name('download');
        
        // Streamer un livre (pour visualisation)
        Route::get('/stream/{token}', [DigitalLoanController::class, 'stream'])->name('stream');
        
        // Révoquer un emprunt
        Route::delete('/revoke/{loan}', [DigitalLoanController::class, 'revoke'])->name('revoke');
        
        // Liste des emprunts du membre
        Route::get('/my-loans', [DigitalLoanController::class, 'myLoans'])->name('my-loans');
    });
});
});

/*
|--------------------------------------------------------------------------
| Routes Administrateurs (OPTIMISÉE)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:member', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des membres
    Route::resource('members', AdminMemberController::class)->except(['dashboard', 'profile']);
    Route::post('/members/{member}/suspend', [AdminMemberController::class, 'suspend'])->name('members.suspend');
    Route::post('/members/{member}/activate', [AdminMemberController::class, 'activate'])->name('members.activate');
    Route::get('/members/{member}/loans', [AdminMemberController::class, 'loans'])->name('members.loans');
    Route::post('/members/{member}/reset-late', [AdminMemberController::class, 'resetLateCount'])->name('members.reset-late');
    
    // Gestion des livres (CRUD complet)
    Route::resource('books', AdminBookController::class);
    Route::post('/books/{book}/digital-upload', [AdminBookController::class, 'uploadDigital'])->name('books.upload-digital');
    Route::delete('/books/{book}/file', [AdminBookController::class, 'deleteFile'])->name('books.delete-file');
    
    // Upload de livres numériques (PDF)
    Route::get('/books/upload', [BookUploadController::class, 'create'])->name('books.upload');
    Route::post('/books/upload', [BookUploadController::class, 'store'])->name('books.upload.store');
    Route::get('/books/digital', [BookUploadController::class, 'index'])->name('books.digital');
    Route::delete('/books/digital/{book}', [BookUploadController::class, 'destroy'])->name('books.digital.destroy');
    
    // Gestion des catégories
    Route::resource('categories', AdminCategoryController::class);
    
    // Gestion des emprunts physiques - ORDRE CORRIGÉ
   Route::controller(AdminLoanController::class)->group(function () {
    Route::get('/loans/expired', 'expired')->name('loans.expired'); // EN PREMIER !
    Route::get('/loans', 'index')->name('loans.index');
    Route::get('/loans/{loan}', 'show')->name('loans.show');
    Route::post('/loans/{loan}/force-return', 'forceReturn')->name('loans.force-return');
   });
    
    // Gestion des emprunts numériques
    Route::get('/digital-loans', [DigitalLoanController::class, 'index'])->name('digital-loans.index');
    Route::post('/digital-loans/{loan}/revoke', [DigitalLoanController::class, 'revoke'])->name('digital-loans.revoke');
    
    // Gestion des réservations
    Route::controller(ReservationController::class)->group(function () {
        Route::get('/reservations', 'index')->name('reservations.index');
        Route::post('/reservations/{reservation}/notify', 'markAsNotified')->name('reservations.notify');
        Route::post('/reservations/cleanup', 'cleanupExpired')->name('reservations.cleanup');
    });
    
    // Gestion des fournisseurs
    Route::resource('providers', ProviderController::class);
    Route::post('/providers/{provider}/test', [ProviderController::class, 'testConnection'])->name('providers.test');
    
    // Informations bibliothèque
    Route::get('/library/edit', [LibraryInfoController::class, 'edit'])->name('library.edit');
    Route::post('/library/update', [LibraryInfoController::class, 'update'])->name('library.update');
    
    // Statistiques
    Route::get('/statistics', [HomeController::class, 'statistics'])->name('statistics');


    // GESTION DES EMPRUNTS NUMÉRIQUES (admin)
    Route::prefix('digital-loans')->name('digital-loans.')->group(function () {
        Route::get('/', [DigitalLoanController::class, 'adminIndex'])->name('index');
        Route::delete('/{loan}', [DigitalLoanController::class, 'adminDestroy'])->name('destroy');
        Route::post('/{loan}/revoke', [DigitalLoanController::class, 'adminRevoke'])->name('revoke');
    });
});