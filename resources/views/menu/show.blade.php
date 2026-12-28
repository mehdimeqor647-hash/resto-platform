<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $dish->name }} — RestoApp</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 24px; max-width: 720px;">
    <p><a href="{{ route('menu.index') }}">← Retour au menu</a></p>

    <small>{{ $dish->category->name ?? 'Sans catégorie' }}</small>
    <h1>{{ $dish->name }}</h1>
    <p><strong>Prix :</strong> {{ number_format($dish->price, 2) }} MAD</p>
    <p><strong>Préparation :</strong> ~{{ $dish->prep_minutes }} min</p>
    <p>{{ $dish->description }}</p>

    @if ($dish->ingredients)
        <p><strong>Ingrédients :</strong> {{ $dish->ingredients }}</p>
    @endif

    <form method="POST" action="{{ route('cart.add', $dish) }}">
        @csrf
        <label>
            Quantité :
            <input type="number" name="quantity" value="1" min="1" style="width: 64px; padding: 6px;">
        </label>
        <button type="submit">Ajouter au panier</button>
    </form>
</body>
</html>