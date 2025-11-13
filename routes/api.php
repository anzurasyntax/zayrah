<?php

use App\Http\Controllers\Api\DealsOfTheDayController;
use App\Http\Controllers\Api\FeaturedCategoriesController;
use App\Http\Controllers\Api\FeaturedVendorsController;
use App\Http\Controllers\Api\FlashSaleController;
use App\Http\Controllers\Api\HeroSliderController;
use App\Http\Controllers\Api\NewArrivalController;
use App\Http\Controllers\Api\RandomProductsController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\UserActivityController;
use Illuminate\Support\Facades\Route;

Route::get('/hero-slider', [HeroSliderController::class, 'index']);
Route::get('/randomProducts', [RandomProductsController::class, 'index']);
Route::get('/featuredVendors', [FeaturedVendorsController::class, 'index']);
Route::get('/featuredCategories', [FeaturedCategoriesController::class, 'index']);
Route::get('/dealsOfTheDay', [DealsOfTheDayController::class, 'index']);
Route::get('/stats', [StatsController::class, 'index']);
Route::get('/new-arrival', [NewArrivalController::class, 'index']);
Route::get('/flash-sale', [FlashSaleController::class, 'index']);


Route::post('/track', [UserActivityController::class, 'store']);
