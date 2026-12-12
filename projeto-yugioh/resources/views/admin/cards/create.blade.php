@extends('layouts.site')
@section('title', 'Adicionar carta ao arquivo')
@section('content')
<section class="admin-form-page"><a class="back-link" href="{{ route('admin.cards.index') }}">← Painel</a><div class="eyebrow">IMPORTAÇÃO VALIDADA</div><h1>Adicionar <em>carta.</em></h1><p>A carta é buscada pela API YGOPRODeck e só entra se vier marcada como pertencente ao formato GOAT. Use o ID numérico da carta.</p>
    <form class="admin-form" method="POST" action="{{ route('admin.cards.store') }}">@csrf<label>Identificador externo<input type="number" min="1" name="external_id" value="{{ old('external_id') }}" required placeholder="Ex.: 46986414"></label>@error('external_id')<div class="form-error">{{ $message }}</div>@enderror<button class="button-gold">Validar e adicionar <span>→</span></button></form>
</section>
@endsection
