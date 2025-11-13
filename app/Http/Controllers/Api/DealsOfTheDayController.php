<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DealsOfTheDayResource;
use App\Models\DealOfDay;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DealsOfTheDayController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $dealsOfTheDay = DealOfDay::with('product.vendor', 'product.category')
            ->running()
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return DealsOfTheDayResource::collection($dealsOfTheDay);
    }
}
