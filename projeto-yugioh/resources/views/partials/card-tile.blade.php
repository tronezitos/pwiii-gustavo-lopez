<a class="card-tile" href="{{ route('cards.show', $card) }}">
    <div class="card-art"><span class="tile-index">NO. {{ str_pad($card->external_id, 8, '0', STR_PAD_LEFT) }}</span>
        @if($card->image_url)<img src="{{ $card->image_url }}" alt="{{ $card->name }}" loading="lazy">@else<div class="no-image">✦</div>@endif
        <span class="tile-open">↗</span>
    </div>
    <div class="card-caption"><span class="kind-tag {{ $card->category }}">{{ ['monster'=>'MONSTRO','spell'=>'MAGIA','trap'=>'ARMADILHA'][$card->category] }}</span>
        <h3>{{ $card->name }}</h3><p>{{ $card->category === 'monster' ? collect([$card->attribute, $card->race, $card->monster_type])->filter()->join(' · ') : collect([$card->card_type, $card->race])->filter()->join(' · ') }}</p>
        @if($card->category === 'monster')<div class="tile-stats"><span>★ {{ $card->level ?? '—' }}</span><span>ATK {{ $card->atk ?? '—' }}</span><span>DEF {{ $card->def ?? '—' }}</span></div>@endif
    </div>
</a>
