<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RandomProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RandomProductsController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $randomProducts = Product::inRandomOrder()->approved()->take(4)->get();

        $randomProducts->load('category', 'vendor');
        return RandomProductResource::collection($randomProducts);
    }
}
