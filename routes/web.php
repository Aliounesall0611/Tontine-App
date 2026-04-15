<?php

use App\Http\Controllers\CotisationController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\OrganisateurController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TontineController;
use Illuminate\Support\Facades\Route;

Route::get('/',function(){return view('admin.pages.dashborad');});
Route::get('/organisateurs/create', [OrganisateurController::class, 'create'])->name('organisateurs.create');
Route::post('/organisateurs', [OrganisateurController::class, 'store'])->name('organisateurs.store');

Route::ressource('membres',[MembreController::class]);
Route::resource('tontines',[TontineController::class]);
Route::resource('cotisations',[CotisationController::class]);