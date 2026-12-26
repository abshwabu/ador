<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions.index');
Route::get('/about', [PageController::class, 'about'])->name('about.index');
Route::get('/process', [PageController::class, 'process'])->name('process.index');
Route::get('/showroom', [PageController::class, 'showroom'])->name('showroom.index');
Route::get('/contact', [PageController::class, 'contact'])->name('contact.index');
Route::get('/team', [TeamController::class, 'index'])->name('team.index');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::post('/quote-request', [QuoteRequestController::class, 'store'])->name('quote-requests.store');
