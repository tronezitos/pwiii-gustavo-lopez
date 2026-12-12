@extends('layouts.site')
@section('title', 'Editar '.$card->name)
@section('content')
<section class="admin-form-page"><a class="back-link" href="{{ route('admin.cards.index') }}">← Painel</a><div class="eyebrow">{{ $card->source }} · ID {{ $card->external_id }}</div><h1>Editar <em>carta.</em></h1>
    <form class="admin-form" method="POST" action="{{ route('admin.cards.update',$card) }}">@csrf @method('PUT')
        <label>Nome<input name="name" value="{{ old('name',$card->name) }}" required></label>@error('name')<div class="form-error">{{ $message }}</div>@enderror
        @if($card->image_url)<img width="90" src="{{ $card->image_url }}" alt="Imagem atual de {{ $card->name }}">@endif
        <label>Nova URL da imagem <small>Opcional. Somente imagens em images.ygoprodeck.com.</small><input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://images.ygoprodeck.com/..."></label>@error('image_url')<div class="form-error">{{ $message }}</div>@enderror
        <label>Descrição / efeito<textarea name="description" rows="6" required>{{ old('description',$card->description) }}</textarea></label>@error('description')<div class="form-error">{{ $message }}</div>@enderror
        <button class="button-gold">Salvar alterações <span>→</span></button>
    </form>
</section>
@endsection
