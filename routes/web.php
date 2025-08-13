<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'contacts/'], function () {
    Route::get('index', [ContactsController::class, 'index'])->name('contacts.index');
    Route::get('create', [ContactsController::class, 'create'])->name('contacts.create');
    Route::get('edit', [ContactsController::class, 'edit'])->name('contacts.edit');
    Route::delete('delete/{contact_id}', [ContactsController::class, 'destroy'])->name('contacts.destroy');
    Route::post('store', [ContactsController::class, 'store'])->name('contacts.store');
    Route::post('contact-import-xml', [ContactsController::class, 'contactimportXml'])->name('contacts.contactimportXml');
});


