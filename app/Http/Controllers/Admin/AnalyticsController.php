<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class AnalyticsController extends Controller
{
    public function index(): Factory|View|JsonResponse
    {
        // Run Python script
        $process = new Process([
            'python', base_path('analytics/analytics.py')
        ]);
        $process->run();

        if (!$process->isSuccessful()) {
            return response()->json(['error' => $process->getErrorOutput()], 500);
        }

        dd($process->getOutput());

        // Pass to view
        return view('admin.analytics.index', compact('analytics'));
    }
}
