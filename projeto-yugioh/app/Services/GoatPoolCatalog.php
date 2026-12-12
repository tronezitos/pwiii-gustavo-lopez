<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoatPoolCatalog
{
    private const URL = 'https://beta.goatformat.com/cards';

    /** @return array<string, true> */
    public function slugs(): array
    {
        return Cache::remember('goat-pool-slugs-v1', now()->addDay(), fn () => $this->downloadSlugs());
    }

    private function downloadSlugs(): array
    {
        $first = Http::timeout(25)->get(self::URL, ['page' => 1])->throw();
        $html = $first->body();
        $total = $this->extractTotal($html);
        if ($total === null) {
            throw new RuntimeException('Não foi possível validar a paginação da lista oficial do Goat Format.');
        }
        if ($total < 1500 || $total > 1800) throw new RuntimeException("A lista oficial retornou {$total} cartas; sincronização cancelada.");

        $slugs = $this->extractSlugs($html);
        $pages = (int) ceil($total / 10);
        foreach (array_chunk(range(2, $pages), 5) as $batch) {
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (int $page) => $pool->as((string) $page)->timeout(25)->get(self::URL, ['page' => $page]),
                $batch,
            ));
            foreach ($batch as $page) {
                $response = $responses[(string) $page];
                $response->throw();
                $slugs = array_merge($slugs, $this->extractSlugs($response->body()));
            }
        }

        $slugs = array_values(array_unique($slugs));
        if (count($slugs) !== $total) {
            throw new RuntimeException('A lista oficial foi recebida incompleta; sincronização cancelada.');
        }

        return array_fill_keys($slugs, true);
    }

    private function extractSlugs(string $html): array
    {
        preg_match_all('~href=["\'](?:https://beta\.goatformat\.com)?/cards/([a-z0-9-]+)(?:[?#][^"\']*)?["\']~i', $html, $matches);
        return $matches[1] ?? [];
    }

    private function extractTotal(string $html): ?int
    {
        preg_match_all('/<p\b[^>]*>(.*?)<\/p>/is', $html, $paragraphs);
        foreach ($paragraphs[1] ?? [] as $paragraph) {
            $plain = preg_replace('/<!--.*?-->/s', ' ', $paragraph);
            $plain = html_entity_decode(strip_tags($plain), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (str_contains($plain, 'Showing') && preg_match('/Showing\s+\d+.*?\bof\s+(\d+)/is', $plain, $match)) {
                return (int) $match[1];
            }
        }

        return null;
    }
}
