<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier — RestoApp</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 24px; max-width: 720px;">
    <h1>Votre panier</h1>
    <p><a href="{{ route('menu.index') }}">← Retour au menu</a> | <a href="{{ route('orders.index') }}">Mes commandes</a></p>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if (empty($cart))
        <p>Votre panier est vide.</p>
    @else
        <ul>
            @foreach ($cart as $item)
                <li>{{ $item['name'] }} — {{ $item['quantity'] }} × {{ number_format($item['price'], 2) }} MAD</li>
            @endforeach
        </ul>
        <p><strong>Sous-total : {{ number_format($subtotal, 2) }} MAD</strong></p>

        <form method="POST" action="{{ route('cart.clear') }}">
            @csrf
            <button type="submit">Vider le panier</button>
        </form>

        <hr style="margin: 20px 0;">
        <h2>Valider la commande</h2>
        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            <p>
                <label>Adresse de livraison :<br>
                    <input type="text" name="delivery_address" required style="width: 360px; padding: 6px;">
                </label>
            </p>
            <p>
                <label>Notes (optionnel) :<br>
                    <input type="text" name="notes" style="width: 360px; padding: 6px;">
                </label>
            </p>
            <button type="submit">Commander</button>
        </form>
    @endif
</body>
</html>