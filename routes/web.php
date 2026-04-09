<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RevisorController;

Route::get('/',[PublicController::class,'homepage'])->name('homepage');

//Creazione articoli
Route::get('/item/create',[ItemController::class,'create'])->middleware('auth')->name('item.create');

//Tutti gli annunci
Route::get('/item/index',[ItemController::class,'index'])->name('item.index');

//Articoli filtrati per categoria
Route::get('/item/category/{category}',[ItemController::class,'category'])->name('item.category');

//Pagina di dettaglio
Route::get('/item/show/{id}',[ItemController::class,'show'])->name('item.show');

//Pagina revisore
Route::get('/revisor',[RevisorController::class,'index'])->middleware('auth')->name('revisor.index');

//Accettazione articoli
Route::patch('/accept/{item}',[RevisorController::class,'accept'])->name('revisor.accept');

//Rifiuto articoli
Route::patch('/reject/{item}',[RevisorController::class,'reject'])->name('revisor.reject');

//Invio email per diventare revisore
Route::get('/revisor-request',[RevisorController::class,'becomeRevisor'])->middleware('auth')->name('revisor.become');

//Fai diventare revisore
Route::get('/make/revisor/{user}',[RevisorController::class,'makeRevisorStore'])->middleware('auth')->name('revisor.make');

//Form richiesta diventare revisore
Route::get('/revisor/request',[RevisorController::class,'becomeRevisorStore'])->middleware('auth')->name('revisor.request');

//Ricerca articoli
Route::get('/search',[PublicController::class,'search'])->name('item.search');

//Indice articoli accettati da specifico utente
Route::get('/user/item',[ItemController::class,'userItem'])->middleware('auth')->name('user.item');

//Torna in revisione
Route::patch('/revisor/revision/{item}',[RevisorController::class,'revision'])->name('revisor.revision');

//Pagina profilo utente
Route::get('/user/profile',[PublicController::class,'profile'])->middleware('auth')->name('user.profile');

//Cambio lingua
Route::post('/lingua/{lang}',[PublicController::class,'lingua'])->name('setLocale');

//About-Us
Route::get('/about-us', [PublicController::class,'aboutUs'])->name('about-us');

//Service
Route::get('/service', [PublicController::class,'service'])->name('service');

