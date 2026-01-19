<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visitor;
use Illuminate\Support\Facades\Http;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Exclude admin routes and API routes from tracking
        if ($request->is('admin/*') || $request->is('api/*')) {
            return $next($request);
        }

        $ip = $request->ip();

        // Simple daily unique visitor check
        if (!Visitor::where('ip_address', $ip)->whereDate('visited_at', today())->exists()) {
            $agent = $request->userAgent();
            $deviceType = $this->getDeviceType($agent);
            $browser = $this->getBrowser($agent);

            // Geolocation Logic
            $city = 'Unknown';
            $country = 'Unknown';

            if ($ip === '127.0.0.1' || $ip === '::1') {
                $city = 'Localhost';
                $country = 'Indonesia'; // Default for dev
            } else {
                try {
                    // Timeout quite short to not impact user experience significantly
                    $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}");
                    if ($response->successful()) {
                        $data = $response->json();
                        if ($data['status'] === 'success') {
                            $city = $data['city'] ?? 'Unknown';
                            $country = $data['country'] ?? 'Unknown';
                        }
                    }
                } catch (\Exception $e) {
                    // Fail silently to record stats anyway
                }
            }

            Visitor::create([
                'ip_address' => $ip,
                'city' => $city,
                'country' => $country,
                'device_type' => $deviceType,
                'browser' => $browser,
                'user_agent' => $agent,
                'visited_at' => now(),
            ]);
        }

        return $next($request);
    }

    private function getDeviceType($agent)
    {
        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $agent)) {
            return 'tablet';
        }

        if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', $agent)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function getBrowser($agent)
    {
        if (strpos($agent, 'Firefox') !== false) return 'Firefox';
        if (strpos($agent, 'Chrome') !== false) return 'Chrome';
        if (strpos($agent, 'Safari') !== false) return 'Safari';
        if (strpos($agent, 'Opera') !== false || strpos($agent, 'OPR') !== false) return 'Opera';
        if (strpos($agent, 'Edge') !== false) return 'Edge';
        if (strpos($agent, 'MSIE') !== false || strpos($agent, 'Trident') !== false) return 'Internet Explorer';

        return 'Other';
    }
}
