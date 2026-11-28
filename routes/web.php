<?php
use Illuminate\Support\Facades\Route; use App\Http\Controllers\SiteController;
Route::get('/',[SiteController::class,'index'])->name('dashboard');
Route::get('/businesses/create',[SiteController::class,'create'])->name('business.create'); Route::post('/businesses',[SiteController::class,'store'])->name('business.store');
Route::get('/businesses/{business}/edit',[SiteController::class,'edit'])->name('business.edit'); Route::put('/businesses/{business}',[SiteController::class,'update'])->name('business.update');
Route::post('/businesses/{business}/generate',[SiteController::class,'generate'])->name('business.generate'); Route::post('/businesses/{business}/confirm-conflicts',[SiteController::class,'confirmConflicts'])->name('business.confirm-conflicts'); Route::post('/businesses/{business}/sections',[SiteController::class,'addSection'])->name('sections.create'); Route::put('/businesses/{business}/sections/{section}',[SiteController::class,'section'])->name('sections.update'); Route::post('/businesses/{business}/publish',[SiteController::class,'publish'])->name('business.publish');
Route::get('/businesses/{business}/preview',[SiteController::class,'preview'])->name('business.preview');
Route::get('/site/{slug}',[SiteController::class,'show'])->name('site.show');
