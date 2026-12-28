<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>RestoApp — Menu</title>
    <style>
        .filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 14px; display: flex; flex-direction: column; gap: 8px; }
        .price { font-weight: bold; color: #b45309; }
    </style>
</head>
<body>
    @include('partials.nav')

    <header>
        <h1>RestoApp — Menu</h1>
        <a href="{{ route('cart.index') }}">Panier ({{ count(session('cart', [])) }})</a>
    </header>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('menu.index') }}" class="filters">
        <a href="{{ route('menu.index') }}">Tout</a>
        @foreach ($categories as $category)
            <a href="{{ route('menu.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>
        @endforeach
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un plat...">
        <button type="submit">Filtrer</button>
    </form>

    <div class="grid">
        @forelse ($dishes as $dish)
            <div class="card">
                <small>{{ $dish->category->name ?? 'Sans catégorie' }}</small>
                <h3><a href="{{ route('menu.show', $dish) }}">{{ $dish->name }}</a></h3>
                <p>{{ $dish->description }}</p>
                <div class="price">{{ number_format($dish->price, 2) }} MAD</div>
                <form method="POST" action="{{ route('cart.add', $dish) }}">
                    @csrf
                    <button type="submit">Ajouter au panier</button>
                </form>
            </div>
        @empty
            <p>Aucun plat trouvé.</p>
        @endforelse
    </div>
</body>
</html>