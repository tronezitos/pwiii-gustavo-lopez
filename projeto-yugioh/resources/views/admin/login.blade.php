@extends('layouts.site')
@section('title', 'Acesso ao arquivo')
@section('content')
<section class="admin-auth"><div class="eyebrow">ÁREA RESTRITA</div><h1>Entrada do <em>arquivo.</em></h1><p>Use as credenciais administrativas configuradas no ambiente.</p>
    <form class="admin-form" method="POST" action="{{ route('admin.login.store') }}">@csrf
        <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>@error('email')<div class="form-error">{{ $message }}</div>@enderror
        <label>Senha<input type="password" name="password" required autocomplete="current-password"></label>@error('password')<div class="form-error">{{ $message }}</div>@enderror
        <button class="button-gold">Entrar no painel <span>→</span></button>
    </form></section>
@endsection
