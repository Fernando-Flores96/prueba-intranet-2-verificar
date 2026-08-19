<?php

use App\Http\Controllers\intranet\inicio\InicioController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return "hola";
// });
Route::get('/',[InicioController::class, 'index'])->name('inicio.index');
Route::get('/personal',[InicioController::class, 'index2'])->name('personal.index');
Route::get('/organigrama',[InicioController::class, 'index3'])->name('organigrama.index');
Route::get('/auni',[InicioController::class, 'index4'])->name('auni.index');


Route::view('layout-light', 'starter_kit.color_version.layout_light')->name('layout_light');
Route::view('layout-dark', 'starter_kit.color_version.layout_dark')->name('layout_dark');

// starter kit->page layout
Route::view('box-layout', 'starter_kit.page_layout.box_layout')->name('box_layout');
Route::view('rtl-layout', 'starter_kit.page_layout.rtl_layout')->name('rtl_layout');

// hide menu on scroll
Route::view('hide-menu-on-scroll', 'starter_kit.hide_menu_on_scroll')->name('hide_menu_on_scroll');

// footers
Route::view('footer-light', 'starter_kit.footers.footer_light')->name('footer_light');
Route::view('footer-dark', 'starter_kit.footers.footer_dark')->name('footer_dark');
Route::view('footer-fixed', 'starter_kit.footers.footer_fixed')->name('footer_fixed');






