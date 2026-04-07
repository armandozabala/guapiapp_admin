<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MapController extends Controller
{
    public function image(Request $request)
    {
        $lat  = (float) $request->get('lat', 0);
        $lon  = (float) $request->get('lon', 0);
        $zoom = (int)   $request->get('zoom', 15);
        $w    = (int)   $request->get('w', 480);
        $h    = (int)   $request->get('h', 140);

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

        $cx = (int) ($w / 2);
        $cy = (int) ($h / 2);

        imagealphablending($img, true);

        $white  = imagecolorallocate($img, 255, 255, 255);
        $indigo = imagecolorallocate($img, 99, 102, 241);
        $dark   = imagecolorallocatealpha($img, 0, 0, 0, 100);

        // Shadow
        imagefilledellipse($img, $cx + 1, $cy + 2, 20, 20, $dark);
        // White ring
        imagefilledellipse($img, $cx, $cy, 22, 22, $white);
        // Indigo fill
        imagefilledellipse($img, $cx, $cy, 16, 16, $indigo);
        // Center dot
        imagefilledellipse($img, $cx, $cy, 5, 5, $white);

        ob_start();
        imagepng($img);
        $out = ob_get_clean();
        imagedestroy($img);

        return $out ?: null;
    }
}
