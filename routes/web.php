<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth'])->group(function ()
{
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('/contacts', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contact.store');
    Route::put('/contacts/{contactId}', [ContactController::class, 'update'])->whereNumber('contactId')->name('contact.update');
    Route::delete('/contacts/{contactId}', [ContactController::class, 'delete'])->whereNumber('contactId')->name('contact.delete');

    Route::get('/contacts/{contactId}/addresses', [AddressController::class, 'index'])->whereNumber('contactId')->name('address.index');
    Route::post('/contacts/{contactId}/addresses', [AddressController::class, 'store'])->whereNumber('contactId')->name('address.store');
    Route::put('/contacts/{contactId}/addresses/{addressId}', [AddressController::class, 'update'])->whereNumber('contactId')->whereNumber('addressId')->name('address.update');
    Route::delete('/contacts/{contactId}/addresses/{addressId}', [AddressController::class, 'delete'])->whereNumber('contactId')->whereNumber('addressId')->name('address.delete');
});

require __DIR__.'/settings.php';
