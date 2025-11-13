<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NewArrivalResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NewArrivalController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $newArrivals = Product::approved()->latest()->get();

        $newArrivals->load('vendor', 'category');
        return NewArrivalResource::collection($newArrivals);
    }
}
