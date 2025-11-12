<?php
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\MedecinLoginController;
use App\Http\Controllers\DisponibiliteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\NouveauMedecinController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('m/login', [MedecinLoginController::class, 'showLoginForm'])->name('medecin.login');
Route::post('m/login', [MedecinLoginController::class, 'login']);
Route::middleware('medecin.auth')->group(function () {
    Route::get('m/dashboard', function () {
        return view('medecin.dashboard');
    })->name('medecin.dashboard');
    Route::get('/nouveau-medecin/register', [NouveauMedecinController::class, 'create'])->name('medecin.register');
    Route::post('/nouveau-medecin/register', [NouveauMedecinController::class, 'store']);

});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/V/{id}', [MedecinController::class, 'index'])->name('rede');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/medecins/index', [MedecinController::class, 'index']);
Route::get('/V/{id}', [MedecinController::class, 'redez'])->name('redez');
Route::get('/medecins', [MedecinController::class, 'index'])->name('medecins.index');
Route::get('/disponibilites', [DisponibiliteController::class, 'index'])->name('disponibilites.index');
Route::post('/disponibilites', [DisponibiliteController::class, 'store'])->name('disponibilites.store');
Route::delete('/disponibilites/{id}', [DisponibiliteController::class, 'destroy'])->name('disponibilites.destroy');
Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::get('disponibilite/pdf/{disponibiliteId}/{patientId}', [DisponibiliteController::class, ])->name('disponibilite.pdf');
require __DIR__.'/auth.php';
