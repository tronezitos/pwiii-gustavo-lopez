@extends('layouts.site')
@section('title', 'A biblioteca do formato GOAT')
@section('content')
<section class="hero">
    <div class="hero-copy"><div class="eyebrow"><span></span> ARQUIVO HISTÓRICO · ABRIL DE 2005</div><h1>O legado das<br><em>cartas clássicas.</em></h1>
        <p>Uma enciclopédia dedicada ao card pool do formato GOAT: as cartas, os efeitos e as histórias que definiram uma era.</p>
        <form class="hero-search" action="{{ route('cards.index') }}"><span>⌕</span><input name="q" placeholder="Busque uma carta clássica..." aria-label="Buscar cartas"><button>Pesquisar <b>→</b></button></form>
        <a class="text-link" href="{{ route('cards.index') }}">Explorar todas as cartas <span>↗</span></a>
    </div>
    <div class="hero-art"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="hero-glyph">𓂀</div>
        @foreach($featured->take(3) as $card)<img class="floating-card fc-{{ $loop->iteration }}" src="{{ $card->image_url }}" alt="{{ $card->name }}">@endforeach
        <div class="seal">DUEL<br>ARCHIVE<br><small>EST. 2005</small></div>
    </div>
    <div class="hero-bottom"><span>UM ACERVO CURADO DO TCG</span><span>001 — 1705 <i>●</i> FORMATO GOAT</span></div>
</section>
<section class="featured-section"><div class="section-heading"><div><div class="eyebrow">PEÇAS DE UM LEGADO</div><h2>Cartas em destaque</h2></div><a class="text-link" href="{{ route('cards.index') }}">Ver catálogo completo <span>→</span></a></div>
    <div class="card-grid">@forelse($featured->take(6) as $card)@include('partials.card-tile', ['card' => $card])@empty
        <div class="empty-state"><div class="empty-icon">✧</div><h3>O arquivo está sendo preparado</h3><p>Configure o banco MySQL e execute a sincronização GOAT para carregar as cartas oficiais.</p><code>php artisan goat:sync</code></div>
    @endforelse</div>
</section>
<section class="archive-note"><div class="note-seal">GOAT<br>2005</div><div><div class="eyebrow">UM RECORTE NO TEMPO</div><h2>Um formato. Uma era.</h2><p>O acervo segue o card pool do formato GOAT histórico, com The Lost Millennium como último booster permitido e os promos de época reconhecidos pela referência oficial.</p></div><a href="https://beta.goatformat.com/learn/goat-format-history" target="_blank" rel="noopener">Conheça os critérios <span>↗</span></a></section>
@endsection
