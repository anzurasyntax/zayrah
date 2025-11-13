<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StatsResource;
use App\Models\Vendor;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index(): StatsResource
    {
        $stats = [
            'customers' => 15000,
            'products_sold' => 45000,
            'years_experience' => 5,
            'vendors' => Vendor::active()->approved()->count()
        ];
        return new StatsResource($stats);
    }
}
