<?php

namespace App\Services;

use App\Models\Card;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GoatCardImporter
{
    public function fetchOne(int $externalId): array
    {
        $pool = app(GoatPoolCatalog::class)->slugs();
        $cards = $this->fetch(['id' => $externalId]);
        abort_if(count($cards) !== 1, 404, 'Carta não encontrada na fonte.');
        $normalized = $this->normalize($cards[0], $pool);
        abort_if($normalized === null, 422, 'A carta não consta na lista histórica do Goat Format.');
        return $normalized;
    }

    public function sync(): int
    {
        $pool = app(GoatPoolCatalog::class)->slugs();
        $accepted = [];
        foreach ($this->fetchPoolRecords() as $card) $accepted[] = $card;
        if (count($accepted) < count($pool) * 0.99 || count($accepted) > count($pool)) {
            throw new RuntimeException('A correspondência com a lista histórica ficou incompleta ('.count($accepted).'/'.count($pool).' cartas; mínimo '.(int) ceil(count($pool) * 0.99).'); nenhum dado foi alterado.');
        }
        $accepted = app(CardImageCache::class)->cacheMany($accepted);
        DB::transaction(function () use ($accepted) {
            foreach (array_chunk($accepted, 200) as $chunk) {
                Card::upsert($chunk, ['external_id'], [
                    'name', 'image_url', 'description', 'category', 'card_type', 'monster_type', 'race', 'attribute',
                    'level', 'atk', 'def', 'release_date', 'source', 'source_url', 'source_updated_at', 'updated_at',
                ]);
            }
            Card::whereNotIn('external_id', array_column($accepted, 'external_id'))->delete();
        });
        return count($accepted);
    }

    private function fetch(array $parameters): array
    {
        $response = Http::acceptJson()->timeout(90)->retry(2, 1000)->get(config('yugioh.api_url'), array_merge([
            'misc' => 'yes',
        ], $parameters));
        $response->throw();
        $cards = $response->json();
        if (is_array($cards) && isset($cards['data']) && is_array($cards['data'])) $cards = $cards['data'];
        if (! is_array($cards) || ! array_is_list($cards)) throw new RuntimeException('Resposta inesperada da API YGOPRODeck.');
        return $cards;
    }

    private function fetchPoolRecords(): array
    {
        $pool = app(GoatPoolCatalog::class)->slugs();
        $accepted = [];
        $offset = 0;
        $total = null;
        $pageSize = 250;
        $pages = 0;

        do {
            $response = Http::acceptJson()->timeout(90)->retry(2, 1000)->get(config('yugioh.api_url'), [
                'misc' => 'yes', 'num' => $pageSize, 'offset' => $offset,
            ]);
            $response->throw();
            $payload = $response->json();
            if (! is_array($payload) || ! is_array($payload['data'] ?? null)) {
                throw new RuntimeException('Resposta paginada inesperada da API YGOPRODeck.');
            }
            $records = $payload['data'];
            $total = isset($payload['meta']['total_rows']) ? (int) $payload['meta']['total_rows'] : $total;
            if ($records === []) break;

            foreach ($records as $record) {
                if ($normalized = $this->normalize($record, $pool)) $accepted[] = $normalized;
            }
            $offset += count($records);
            $pages++;
            if ($pages > 100) throw new RuntimeException('A paginação da API excedeu o limite de segurança.');
        } while ($total === null ? count($records) === $pageSize : $offset < $total);

        return $accepted;
    }

    private function normalize(array $card, array $pool): ?array
    {
        if (! isset($card['id'], $card['name'], $card['type'], $card['desc'])) return null;
        if (! isset($pool[Str::slug((string) $card['name'])])) return null;

        $type = (string) $card['type'];
        $frame = strtolower((string) ($card['frameType'] ?? ''));
        $category = str_contains($frame, 'spell') ? 'spell' : (str_contains($frame, 'trap') ? 'trap' : 'monster');
        $releaseDate = data_get($card, 'misc_info.0.tcg_date');

        return [
            'external_id' => (int) $card['id'], 'name' => $card['name'],
            'image_url' => data_get($card, 'card_images.0.image_url'),
            'description' => $card['desc'], 'category' => $category, 'card_type' => $type,
            'monster_type' => $category === 'monster' ? $this->monsterSubtype($type) : null,
            'race' => $card['race'] ?? null, 'attribute' => $card['attribute'] ?? null,
            'level' => $card['level'] ?? null, 'atk' => $card['atk'] ?? null, 'def' => $card['def'] ?? null,
            'release_date' => $releaseDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $releaseDate) ? $releaseDate : null,
            'source' => 'YGOPRODeck API + Goat Format card pool',
            'source_url' => 'https://db.ygoprodeck.com/api/v7/cardinfo.php?id='.$card['id'],
            'source_updated_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ];
    }

    private function monsterSubtype(string $type): string
    {
        foreach (['Fusion', 'Ritual', 'Spirit', 'Toon', 'Union', 'Gemini', 'Flip', 'Tuner', 'Token', 'Normal', 'Effect'] as $subtype) {
            if (str_contains($type, $subtype)) return $subtype;
        }
        return 'Other';
    }
}
