<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\GoatCardImporter;
use App\Services\CardImageCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AdminCardController extends Controller
{
    public function index()
    {
        $cards = Card::query()->orderBy('name')->paginate(30);
        return view('admin.cards.index', compact('cards'));
    }

    public function create() { return view('admin.cards.create'); }
    public function edit(Card $card) { return view('admin.cards.edit', compact('card')); }

    public function store(Request $request, GoatCardImporter $importer, CardImageCache $images)
    {
        $data = $request->validate(['external_id' => ['required', 'integer', 'min:1']]);
        try {
            $card = $importer->fetchOne((int) $data['external_id']);
            $card['image_url'] = $images->cacheOne($card['external_id'], $card['image_url']);
            Card::updateOrCreate(['external_id' => $card['external_id']], $card);
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors(['external_id' => $exception->getMessage()])->withInput();
        }
        return redirect()->route('admin.cards.index')->with('status', 'Carta GOAT adicionada/atualizada.');
    }

    public function update(Request $request, Card $card, CardImageCache $images)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'], 'description' => ['required', 'string'],
            'image_url' => ['nullable', 'url', 'starts_with:https://images.ygoprodeck.com/'],
        ]);
        if (! empty($data['image_url'])) {
            $cached = $images->cacheOne($card->external_id, $data['image_url'], force: true);
            if (! $cached) return back()->withErrors(['image_url' => 'Não foi possível baixar a imagem indicada.'])->withInput();
            $data['image_url'] = $cached;
        } else {
            unset($data['image_url']);
        }
        $card->update($data);
        return redirect()->route('admin.cards.index')->with('status', 'Carta atualizada.');
    }

    public function destroy(Card $card)
    {
        if (str_starts_with((string) $card->image_url, '/storage/cards/')) {
            Storage::disk('public')->delete(substr($card->image_url, strlen('/storage/')));
        }
        $card->delete();
        return redirect()->route('admin.cards.index')->with('status', 'Carta removida do catálogo.');
    }

    public function sync()
    {
        try {
            Artisan::call('goat:sync');
            $output = trim(Artisan::output());
            if (Artisan::exitCode() !== 0) return back()->withErrors(['sync' => $output ?: 'Falha ao sincronizar.']);
            return back()->with('status', $output);
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors(['sync' => 'Não foi possível conectar à API GOAT. Confira a conexão e os logs.']);
        }
    }
}
