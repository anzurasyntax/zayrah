<?php

namespace App\Http\Controllers;

use App\Models\UserActivityLog;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(): Factory|View
    {
        $activities = UserActivityLog::all();

        return view('admin.activity.index', compact('activities'));
    }

    public function show($id): Factory|View
    {
        $activity = UserActivityLog::findOrFail($id);
        return view('admin.activity.show', compact('activity'));
    }

    public function destroy($id): RedirectResponse
    {
        $activity = UserActivityLog::findOrFail($id);
        $activity->delete();

        return redirect()->route('admin.activity')
            ->with('success', 'Activity log deleted successfully.');
    }


}
