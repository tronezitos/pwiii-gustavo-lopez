@extends('layouts.site')
@section('title', 'Painel do arquivo')
@section('content')
<section class="admin-page"><div class="admin-top"><div><div class="eyebrow">CURADORIA DO ACERVO</div><h1>Painel <em>administrativo.</em></h1></div><form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="button-quiet">Sair ↗</button></form></div>
    @if(session('status'))<div class="notice-success">{{ session('status') }}</div>@endif @if($errors->any())<div class="notice-error">{{ $errors->first() }}</div>@endif
    <div class="admin-actions"><div><b>{{ number_format($cards->total(),0,',','.') }}</b><span>cartas no banco local</span></div><div class="action-row"><form method="POST" action="{{ route('admin.sync') }}">@csrf<button class="button-quiet">⟳ Sincronizar card pool</button></form><a class="button-gold" href="{{ route('admin.cards.create') }}">+ Adicionar carta</a></div></div>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>CARTA</th><th>CATEGORIA / TIPO</th><th>ID EXTERNO</th><th>FONTE</th><th>AÇÕES</th></tr></thead><tbody>@forelse($cards as $card)<tr><td><div class="table-card">@if($card->image_url)<img src="{{ $card->image_url }}" alt="">@endif<strong>{{ $card->name }}</strong></div></td><td>{{ $card->category }} · {{ $card->card_type }}</td><td>{{ $card->external_id }}</td><td>{{ $card->source }}</td><td><div class="table-actions"><a href="{{ route('admin.cards.edit',$card) }}">Editar</a><form method="POST" action="{{ route('admin.cards.destroy',$card) }}" onsubmit="return confirm('Remover {{ addslashes($card->name) }} do catálogo?')">@csrf @method('DELETE')<button>Remover</button></form></div></td></tr>@empty<tr><td colspan="5" class="table-empty">Nenhuma carta sincronizada. Execute a sincronização para carregar o acervo verificado.</td></tr>@endforelse</tbody></table></div>
    @include('partials.pagination', ['paginator' => $cards])
</section>
@endsection
