<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class CardImageCache
{
    public function cacheOne(int $externalId, ?string $url, bool $force = false): ?string
    {
        if (! $this->isAllowed($url)) return null;
        $path = "cards/{$externalId}.jpg";
        if (! $force && Storage::disk('public')->exists($path)) return '/storage/'.$path;
        $response = Http::timeout(20)->get($url);
        if (! $this->isImage($response->status(), $response->header('Content-Type'), $response->body())) return null;
        Storage::disk('public')->put($path, $response->body());

        return '/storage/'.$path;
    }

    public function cacheMany(array $cards): array
    {
        foreach (array_chunk($cards, 5, true) as $batch) {
            $pending = [];
            foreach ($batch as $key => $card) {
                $url = $card['image_url'] ?? null;
                $path = 'cards/'.$card['external_id'].'.jpg';
                if (Storage::disk('public')->exists($path)) $cards[$key]['image_url'] = '/storage/'.$path;
                elseif ($this->isAllowed($url)) $pending[$key] = $url;
                else $cards[$key]['image_url'] = null;
            }
            if ($pending === []) continue;

            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (int|string $key, string $url) => $pool->as((string) $key)->timeout(20)->get($url),
                array_keys($pending), array_values($pending),
            ));
            foreach ($pending as $key => $url) {
                $response = $responses[(string) $key];
                $body = $response->body();
                if (! $this->isImage($response->status(), $response->header('Content-Type'), $body)) {
                    $cards[$key]['image_url'] = null;
                    continue;
                }
                $path = 'cards/'.$cards[$key]['external_id'].'.jpg';
                Storage::disk('public')->put($path, $body);
                $cards[$key]['image_url'] = '/storage/'.$path;
            }
        }

        $expected = count(array_filter($cards, fn ($card) => ! empty($card['external_id'])));
        $cached = count(array_filter($cards, fn ($card) => str_starts_with((string) ($card['image_url'] ?? ''), '/storage/cards/')));
        if ($expected > 0 && $cached < $expected * 0.99) {
            throw new \RuntimeException('Não foi possível armazenar pelo menos 99% das imagens; catálogo não alterado.');
        }

        return $cards;
    }

    private function isAllowed(?string $url): bool
    {
        return is_string($url) && parse_url($url, PHP_URL_SCHEME) === 'https'
            && parse_url($url, PHP_URL_HOST) === 'images.ygoprodeck.com';
    }

    private function isImage(int $status, ?string $contentType, string $body): bool
    {
        return $status >= 200 && $status < 300
            && str_starts_with(strtolower((string) $contentType), 'image/')
            && strlen($body) > 0 && strlen($body) <= 5_000_000;
    }
}
