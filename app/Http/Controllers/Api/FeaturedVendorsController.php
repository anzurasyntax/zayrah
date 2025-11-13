<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FeaturedVendorsResource;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FeaturedVendorsController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $featuredVendors = Vendor::active()->approved()->withCount('products')->inRandomOrder()->take(4)->get();

        return FeaturedVendorsResource::collection($featuredVendors);
    }
}
