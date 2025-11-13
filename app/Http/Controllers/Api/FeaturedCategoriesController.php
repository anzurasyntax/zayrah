<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FeaturedCategoriesResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FeaturedCategoriesController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $featuredCategories = Category::active()->approved()->withCount('products')->inRandomOrder()->take(4)->get();

        $featuredCategories->load('vendor');
        return FeaturedCategoriesResource::collection($featuredCategories);
    }
}
