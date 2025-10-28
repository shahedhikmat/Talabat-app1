<?php
use App\Http\Controllers\Admin\RestaurantController;
use App\Http\Controllers\Client\RestaurantController as ClientRestaurantController;



Route::get('/', [ClientRestaurantController::class, 'index'])->name('restaurants.index');


Route::get('/restaurants/{restaurant}', [ClientRestaurantController::class, 'show'])->name('restaurants.show');

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->group(function () {

    Route::resource('restaurants', RestaurantController::class);
});
