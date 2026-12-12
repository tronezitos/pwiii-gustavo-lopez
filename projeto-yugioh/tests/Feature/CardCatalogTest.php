<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Services\GoatCardImporter;
use App\Services\GoatPoolCatalog;
use App\Services\CardImageCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CardCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_catalog_search_and_historical_filters_show_matching_cards(): void
    {
        Card::create([
            'external_id' => 46986414, 'name' => 'Dark Magician', 'description' => 'The ultimate wizard.',
            'category' => 'monster', 'card_type' => 'Normal Monster', 'monster_type' => 'Normal',
            'attribute' => 'DARK', 'level' => 7, 'atk' => 2500, 'def' => 2100,
            'source' => 'fixture',
        ]);
        Card::create([
            'external_id' => 83764718, 'name' => 'Dark Hole', 'description' => 'Destroy all monsters.',
            'category' => 'spell', 'card_type' => 'Spell Card', 'source' => 'fixture',
        ]);

        $this->get('/cartas?q=Dark&category=monster&type=Normal%20Monster&attribute=DARK&level=7&monster_type=Normal')
            ->assertOk()->assertSee('Dark Magician')->assertDontSee('Dark Hole');
    }

    public function test_home_page_renders_without_seeded_example_cards(): void
    {
        $this->get('/')->assertOk()->assertSee('O legado das')->assertSee('Explorar todas as cartas');
    }

    public function test_card_detail_shows_only_applicable_monster_stats(): void
    {
        $card = Card::create([
            'external_id' => 46986414, 'name' => 'Dark Magician', 'description' => 'The ultimate wizard.',
            'category' => 'monster', 'card_type' => 'Normal Monster', 'monster_type' => 'Normal',
            'attribute' => 'DARK', 'level' => 7, 'atk' => 2500, 'def' => 2100,
            'source' => 'fixture',
        ]);
        $this->get(route('cards.show', $card))->assertOk()->assertSee('2500')->assertSee('2100')->assertSee('46986414');
    }

    public function test_spell_card_details_do_not_render_monster_only_fields(): void
    {
        $card = Card::create([
            'external_id' => 55144522, 'name' => 'Polymerization', 'description' => 'Fusion Summon.',
            'category' => 'spell', 'card_type' => 'Spell Card', 'race' => 'Normal',
            'source' => 'fixture',
        ]);
        $this->get(route('cards.show', $card))->assertOk()->assertSee('Polymerization')->assertDontSee('ATRIBUTO')->assertDontSee('ATK');
    }

    public function test_administrative_routes_require_a_session(): void
    {
        $this->get('/admin')->assertForbidden();
        $this->post('/admin/sincronizar')->assertForbidden();
    }

    public function test_manual_import_requires_the_historical_allowlist(): void
    {
        Cache::put('goat-pool-slugs-v1', ['dark-magician' => true], now()->addHour());
        Http::fake(['*' => Http::sequence()->push([[
            'id' => 46986414, 'name' => 'Dark Magician', 'type' => 'Normal Monster',
            'frameType' => 'normal', 'desc' => 'The ultimate wizard.', 'attribute' => 'DARK',
            'level' => 7, 'atk' => 2500, 'def' => 2100,
            'card_images' => [['image_url' => 'https://images.ygoprodeck.com/images/cards/46986414.jpg']],
            'misc_info' => [['tcg_date' => '2002-03-08']],
        ]])->push([[
            'id' => 99999999, 'name' => 'Modern Card', 'type' => 'Effect Monster',
            'frameType' => 'effect', 'desc' => 'Modern text.',
            'misc_info' => [['formats' => ['tcg'], 'tcg_date' => '2024-01-01']],
        ]])]);

        $card = app(GoatCardImporter::class)->fetchOne(46986414);
        $this->assertSame('monster', $card['category']);
        $this->assertSame('Normal', $card['monster_type']);

        try {
            app(GoatCardImporter::class)->fetchOne(99999999);
            $this->fail('A carta sem o marcador GOAT não pode ser importada.');
        } catch (HttpException $exception) {
            $this->assertSame(422, $exception->getStatusCode());
        }
    }

    public function test_official_pool_scraper_builds_an_allowlist_from_all_pages(): void
    {
        Http::fake(function ($request) {
            preg_match('/[?&]page=(\d+)/', $request->url(), $match);
            $page = (int) ($match[1] ?? 1);
            $html = '<main><p>Showing <!-- -->1<!-- -->–<!-- -->10<!-- --> of <!-- -->1705</p>';
            for ($number = (($page - 1) * 10) + 1; $number <= min($page * 10, 1705); $number++) {
                $html .= '<a href="/cards/fixture-card-'.$number.'">Fixture Card '.$number.'</a>';
            }
            return Http::response($html.'</main>');
        });

        $pool = app(GoatPoolCatalog::class)->slugs();
        $this->assertCount(1705, $pool);
        $this->assertArrayHasKey('fixture-card-1705', $pool);
    }

    public function test_card_image_cache_downloads_only_ygoprodeck_images(): void
    {
        Storage::fake('public');
        Http::fake(['images.ygoprodeck.com/*' => Http::response('image-bytes', 200, ['Content-Type' => 'image/jpeg'])]);

        $path = app(CardImageCache::class)->cacheOne(46986414, 'https://images.ygoprodeck.com/images/cards/46986414.jpg');
        $this->assertSame('/storage/cards/46986414.jpg', $path);
        Storage::disk('public')->assertExists('cards/46986414.jpg');
        $this->assertSame('/storage/cards/46986414.jpg', app(CardImageCache::class)->cacheOne(46986414, 'https://images.ygoprodeck.com/images/cards/46986414.jpg'));
        $this->assertNull(app(CardImageCache::class)->cacheOne(1, 'https://example.com/card.jpg'));
        Http::assertSentCount(1);
    }
}
