<?php
use App\Http\Controllers\BidController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Models\Item;


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Page d'accueil avec tous les items
Route::get('/', function () {
    $items = Item::all();
    return view('welcome', compact('items'));
});

// Page détail d'un item
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

// Enchérir
Route::post('/items/{item}/bids', [BidController::class, 'store'])->name('bids.store');

// Creer la page mes enchéres

Route::middleware('auth')->group(function () {
    Route::get('/mes-encheres', [BidController::class, 'userBids'])->name('bids.user');
});


Route::get('/items', [ItemController::class, 'index'])->name('items.index');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


require __DIR__.'/auth.php';

