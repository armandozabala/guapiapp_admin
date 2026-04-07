<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MapController extends Controller
{
    public function image(Request $request)
    {
        $lat  = max(-90,  min(90,  (float) $request->get('lat', 0)));
        $lon  = max(-180, min(180, (float) $request->get('lon', 0)));
        $zoom = max(1,    min(19,  (int)   $request->get('zoom', 15)));
        $w    = max(100,  min(640, (int)   $request->get('w', 480)));
        $h    = max(60,   min(400, (int)   $request->get('h', 140)));

        // 1st attempt: staticmap.openstreetmap.de supports markers natively
        $osmUrl = "https://staticmap.openstreetmap.de/staticmap.php"
            . "?center={$lat},{$lon}"
            . "&zoom={$zoom}"
            . "&size={$w}x{$h}"
            . "&markers={$lat},{$lon},ol-marker";

        $body = $this->fetch($osmUrl);

        // 2nd attempt: Wikimedia tile + GD marker overlay
        if (! $body) {
            $wikiUrl = "https://maps.wikimedia.org/img/osm-intl,{$zoom},{$lat},{$lon},{$w}x{$h}.png";
            $body = $this->fetch($wikiUrl);

            if ($body && function_exists('imagecreatefromstring')) {
                $body = $this->overlayMarker($body, $w, $h) ?? $body;
            }
        }

        if (! $body) {
            abort(502);
        }

        return response($body, 200, [
            'Content-Type'  => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function fetch(string $url): ?string
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'GuapiApp/1.0 (contacto@guapi.app)',
            ])->timeout(8)->get($url);

            if ($response->successful() && str_starts_with($response->header('Content-Type') ?? '', 'image/')) {
                return $response->body();
            }

            Log::warning("MapController: {$url} → HTTP {$response->status()} / {$response->header('Content-Type')}");
        } catch (\Throwable $e) {
            Log::warning("MapController: fetch failed for {$url}: " . $e->getMessage());
        }

        return null;
    }

    private function overlayMarker(string $imageData, int $w, int $h): ?string
    {
        $img = @imagecreatefromstring($imageData);
        if (! $img) {
            return null;
        }

        imagealphablending($img, true);
        imagesavealpha($img, true);

        // Pin tip points to image center (the geocoded coordinates)
        $tipX = (int) ($w / 2);
        $tipY = (int) ($h / 2);

        // Marker dimensions  (matches the standard blue teardrop in the image)
        $mW = 24;   // marker width
        $mH = 34;   // total marker height
        $r  = (int) ($mW / 2);  // circle radius

        // Circle center sits above the tip
        $cx = $tipX;
        $cy = $tipY - $mH + $r;

        // Colors — standard blue teardrop (#1565C0 / #1E88E5)
        $blue    = imagecolorallocate($img, 30, 136, 229);   // #1E88E5
        $outline = imagecolorallocate($img, 13,  71, 161);   // #0D47A1 (darker edge)
        $white   = imagecolorallocate($img, 255, 255, 255);
        $shadow  = imagecolorallocatealpha($img, 0, 0, 0, 100);

        // Drop shadow beneath tip
        imagefilledellipse($img, $tipX + 2, $tipY + 3, 16, 5, $shadow);

        // --- Teardrop body ---
        // Triangle from bottom of circle to the tip
        imagefilledpolygon($img, [
            $cx - $r + 4, $cy + 4,
            $cx + $r - 4, $cy + 4,
            $tipX, $tipY,
        ], $outline);
        imagefilledpolygon($img, [
            $cx - $r + 5, $cy + 3,
            $cx + $r - 5, $cy + 3,
            $tipX, $tipY - 1,
        ], $blue);

        // Outer circle (dark outline)
        imagefilledellipse($img, $cx, $cy, $mW + 2, $mW + 2, $outline);
        // Main blue circle
        imagefilledellipse($img, $cx, $cy, $mW,     $mW,     $blue);

        // White inner dot
        $dotR = (int) ($mW * 0.32);
        imagefilledellipse($img, $cx, $cy, $dotR * 2, $dotR * 2, $white);

        ob_start();
        imagepng($img);
        $out = ob_get_clean();
        imagedestroy($img);

        return $out ?: null;
    }
}
