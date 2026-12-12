<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function home()
    {
        $featured = Card::query()->whereIn('name', [
            'Dark Magician', 'Blue-Eyes White Dragon', 'Dark Magician Girl', 'Red-Eyes B. Dragon',
            'Black Luster Soldier - Envoy of the Beginning', 'Thousand-Eyes Restrict',
        ])->orderBy('name')->get()->keyBy('name');
        return view('home', compact('featured'));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'], 'category' => ['nullable', 'in:monster,spell,trap'],
            'type' => ['nullable', 'string', 'max:100'], 'attribute' => ['nullable', 'string', 'max:20'],
            'level' => ['nullable', 'integer', 'between:1,13'], 'monster_type' => ['nullable', 'string', 'max:100'],
        ]);
        $cards = Card::query()->search($filters['q'] ?? null)
            ->when($filters['category'] ?? null, fn ($query, $value) => $query->where('category', $value))
            ->when($filters['type'] ?? null, fn ($query, $value) => $query->where('card_type', $value))
            ->when($filters['attribute'] ?? null, fn ($query, $value) => $query->where('attribute', $value))
            ->when($filters['level'] ?? null, fn ($query, $value) => $query->where('level', $value))
            ->when($filters['monster_type'] ?? null, fn ($query, $value) => $query->where('card_type', 'like', '%'.$value.'%'))
            ->orderBy('name')->paginate(24)->withQueryString();
        $types = Card::query()->when($filters['category'] ?? null, fn ($query, $value) => $query->where('category', $value))->distinct()->orderBy('card_type')->pluck('card_type');
        $attributes = Card::query()->whereNotNull('attribute')->distinct()->orderBy('attribute')->pluck('attribute');
        $monsterTypes = collect(['Normal', 'Effect', 'Fusion', 'Ritual', 'Flip', 'Spirit', 'Toon', 'Union', 'Gemini']);
        return view('cards.index', compact('cards', 'filters', 'types', 'attributes', 'monsterTypes'));
    }

    public function show(Card $card)
    {
        return view('cards.show', compact('card'));
    }
}
