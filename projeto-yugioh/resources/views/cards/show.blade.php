@extends('layouts.site')
@section('title', $card->name)
@section('content')
<section class="detail-page"><a class="back-link" href="{{ url()->previous() }}">← Voltar ao catálogo</a><div class="detail-layout">
    <div class="detail-art-frame">@if($card->image_url)<img src="{{ $card->image_url }}" alt="{{ $card->name }}">@else<div class="no-image">✦</div>@endif<span class="detail-number">CARD ID · {{ $card->external_id }}</span></div>
    <article class="detail-copy"><div class="eyebrow">{{ ['monster'=>'MONSTRO','spell'=>'MAGIA','trap'=>'ARMADILHA'][$card->category] }} · ACERVO GOAT</div><h1>{{ $card->name }}</h1><div class="detail-type">{{ $card->card_type }}@if($card->race) · {{ $card->race }}@endif</div>
        @if($card->category === 'monster')<div class="stat-grid">@if($card->attribute)<div><small>ATRIBUTO</small><strong>{{ $card->attribute }}</strong></div>@endif @if($card->level)<div><small>NÍVEL</small><strong>★ {{ $card->level }}</strong></div>@endif @if(!is_null($card->atk))<div><small>ATK</small><strong>{{ $card->atk }}</strong></div>@endif @if(!is_null($card->def))<div><small>DEF</small><strong>{{ $card->def }}</strong></div>@endif</div>@endif
        <div class="effect-block"><h2>{{ $card->category === 'monster' && $card->monster_type === 'Normal' ? 'Descrição' : 'Texto da carta' }}</h2><p>{{ $card->description }}</p></div>
        <div class="detail-source"><span>IDENTIFICADOR</span><strong>{{ $card->external_id }}</strong>@if($card->release_date)<span>LANÇAMENTO TCG</span><strong>{{ $card->release_date->format('d/m/Y') }}</strong>@endif</div>
        <a class="source-link" href="{{ $card->source_url }}" target="_blank" rel="noopener">Fonte dos dados: {{ $card->source }} ↗</a>
    </article>
</div></section>
@endsection
