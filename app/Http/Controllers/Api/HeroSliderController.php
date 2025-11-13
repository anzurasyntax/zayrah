<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HeroSliderResource;
use App\Models\HeroSlider;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HeroSliderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $heroSliders = HeroSlider::select('title', 'image')->get();

        return HeroSliderResource::collection($heroSliders);

    }
}
