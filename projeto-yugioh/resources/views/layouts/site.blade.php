<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GOAT Archive') · Yu-Gi-Oh!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/site.js'])
</head>
<body>
<div class="site-shell">
    <header class="topbar"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">Y</span><span><strong>GOAT ARCHIVE</strong><small>YU-GI-OH! · TCG 2005</small></span></a>
        <nav><a href="{{ route('cards.index') }}">Enciclopédia</a><a href="{{ route('cards.index', ['category' => 'monster']) }}">Monstros</a><a href="{{ route('cards.index', ['category' => 'spell']) }}">Magias</a><a href="{{ route('cards.index', ['category' => 'trap']) }}">Armadilhas</a></nav>
        <a class="admin-link" href="{{ route('admin.login') }}">Arquivo <span>↗</span></a>
    </header>
    <main>@yield('content')</main>
    <footer class="footer"><span>GOAT ARCHIVE <i>·</i> Um registro do card pool clássico</span><span>Referência histórica: <a href="https://beta.goatformat.com/learn/goat-format-history" target="_blank" rel="noopener">Goat Format</a> · Dados: <a href="https://ygoprodeck.com/api-guide/" target="_blank" rel="noopener">YGOPRODeck</a></span></footer>
</div>
</body>
</html>
