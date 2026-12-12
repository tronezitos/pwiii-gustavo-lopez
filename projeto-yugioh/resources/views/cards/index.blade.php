@extends('layouts.site')
@section('title', 'Catálogo de cartas')
@section('content')
<section class="catalog-head"><div class="eyebrow"><span></span> A ENCICLOPÉDIA · CARD POOL HISTÓRICO</div><h1>O catálogo <em>GOAT.</em></h1><p>Cartas clássicas verificadas no recorte histórico do formato.</p>
    <form class="filter-panel" action="{{ route('cards.index') }}" method="GET">
        <label class="search-control"><span>⌕</span><input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nome da carta..."></label>
        <select name="category"><option value="">Todas as categorias</option><option value="monster" @selected(($filters['category'] ?? '') === 'monster')>Monstros</option><option value="spell" @selected(($filters['category'] ?? '') === 'spell')>Magias</option><option value="trap" @selected(($filters['category'] ?? '') === 'trap')>Armadilhas</option></select>
        <select name="type"><option value="">Tipo de carta</option>@foreach($types as $type)<option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>@endforeach</select>
        <select name="attribute"><option value="">Atributo</option>@foreach($attributes as $attribute)<option value="{{ $attribute }}" @selected(($filters['attribute'] ?? '') === $attribute)>{{ $attribute }}</option>@endforeach</select>
        <select name="level"><option value="">Nível</option>@for($i=1;$i<=12;$i++)<option value="{{ $i }}" @selected((string)($filters['level'] ?? '') === (string)$i)>{{ $i }} estrelas</option>@endfor</select>
        <select name="monster_type"><option value="">Tipo de monstro</option>@foreach($monsterTypes as $type)<option value="{{ $type }}" @selected(($filters['monster_type'] ?? '') === $type)>{{ $type }}</option>@endforeach</select>
        <button class="button-gold">Aplicar filtros <span>→</span></button>
    </form>
</section>
<section class="catalog-results"><div class="results-meta"><span><b>{{ number_format($cards->total(), 0, ',', '.') }}</b> cartas encontradas</span><span>ORDEM ALFABÉTICA <i>·</i> 24 POR PÁGINA</span></div>
    @if($cards->count())<div class="card-grid">@foreach($cards as $card)@include('partials.card-tile', ['card' => $card])@endforeach</div>@include('partials.pagination', ['paginator' => $cards])@else<div class="empty-state"><div class="empty-icon">⌕</div><h3>Nenhuma carta encontrada</h3><p>Revise os filtros ou tente outro nome.</p><a class="text-link" href="{{ route('cards.index') }}">Limpar pesquisa ↗</a></div>@endif
</section>
@endsection
