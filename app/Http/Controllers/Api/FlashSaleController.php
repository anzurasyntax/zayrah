<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FlashSaleResource;
use App\Models\DealOfDay;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FlashSaleController extends Controller
{
//    public function index(): JsonResponse|AnonymousResourceCollection
//    {
//        $now = Carbon::now();
//
//        $deals = DealOfDay::with('product')
//            ->where('is_active', true)
//            ->whereDate('deal_date', $now->toDateString())
//            ->whereTime('start_time', '<=', $now->toTimeString())
//            ->whereTime('end_time', '>=', $now->toTimeString())
//            ->get();
//
//        if($deals->isEmpty()) {
//            return response()->json([
//                'message' => 'No data found'
//            ]);
//        }
//        return FlashSaleResource::collection($deals);
//    }

    public function index(): JsonResponse
    {
        $students = [
            ["Name" => "Ali Khan", "Roll_No" => 101, "Department" => "Stat", "GPA" => 3.5],
            ["Name" => "Sara Ahmed", "Roll_No" => 402, "Department" => "Math", "GPA" => 3.8],
            ["Name" => "Bilal Akram", "Roll_No" => 156, "Department" => "Physics", "GPA" => 3.2],
            ["Name" => "Maria Ali", "Roll_No" => 175, "Department" => "CS", "GPA" => 2.9],
        ];

        return response()->json($students);
    }
}
