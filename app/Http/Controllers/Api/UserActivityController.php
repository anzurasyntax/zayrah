<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserActivityController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $city = null;
        $country = null;

        if ($request->filled(['latitude', 'longitude'])) {
            try {
                $response = Http::withoutVerifying()->get("https://nominatim.openstreetmap.org/reverse", [
                    'lat'    => $request->latitude,
                    'lon'    => $request->longitude,
                    'format' => 'json',
                ]);

                if ($response->successful()) {
                    $geo = $response->json();
                    $city = $geo['address']['city']
                        ?? $geo['address']['town']
                        ?? $geo['address']['village']
                        ?? $geo['address']['municipality']
                        ?? $geo['address']['county']
                        ?? null;

                    $country = $geo['address']['country'] ?? null;
                }
            } catch (\Exception $e) {
                \Log::error("Reverse Geocoding Error: " . $e->getMessage());
            }
        }

        if (!$city && !$country) {
            $ip = $request->header('CF-Connecting-IP')
                ?? $request->header('X-Forwarded-For')
                ?? $request->ip();

            if ($ip === "127.0.0.1" || $ip === "::1") {
                $ip = "39.45.204.50";
            }

            try {
                $ipResponse = Http::get("http://ip-api.com/json/{$ip}?fields=status,country,city");
                if ($ipResponse->successful()) {
                    $ipData = $ipResponse->json();
                    if (($ipData['status'] ?? null) === "success") {
                        $city = $ipData['city'] ?? null;
                        $country = $ipData['country'] ?? null;
                    }
                }
            } catch (\Exception $e) {
                \Log::error("IP Lookup Error: " . $e->getMessage());
            }
        }

        $sessionId = session()->getId();
        $visitorId = $request->visitor_id ?? null;

        $ipAddress = $request->header('CF-Connecting-IP')
            ?? $request->header('X-Forwarded-For')
            ?? $request->ip();

        $userAgent = $request->header('User-Agent') ?? null;

        $log = UserActivityLog::firstOrCreate(
            [
                'session_id' => $sessionId,
                'visitor_id' => $visitorId,
                'page'       => $request->page
            ],
            [
                'user_id'    => auth()->id(),
                'action'     => null,
                'time_spent' => 0,
                'latitude'   => null,
                'longitude'  => null,
                'city'       => null,
                'country'    => null,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'metadata'   => json_encode([])
            ]
        );

        $existingMeta = json_decode($log->metadata ?? '[]', true);
        $mergedMeta   = array_merge($existingMeta, $request->input('metadata', []));
        $log->update([
            'user_id'    => auth()->id(),
            'action'     => $request->action ?? $log->action,
            'time_spent' => $request->time_spent ?? $log->time_spent,
            'latitude'   => $request->latitude ?? $log->latitude,
            'longitude'  => $request->longitude ?? $log->longitude,
            'city'       => $city ?? $log->city,
            'country'    => $country ?? $log->country,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'metadata'   => json_encode($mergedMeta),
        ]);

        return response()->json(['status' => 'success', 'log_id' => $log->id]);
    }



}
