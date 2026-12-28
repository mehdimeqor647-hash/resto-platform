<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes commandes — RestoApp</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 24px; max-width: 820px;">
    @include('partials.nav')

    <h1>Mes commandes</h1>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @forelse ($orders as $order)
        <div style="border: 1px solid #ddd; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <strong>Commande #{{ $order->id }}</strong> — Statut : {{ $order->status }}<br>
            <small>Adresse : {{ $order->delivery_address }}</small>
            <ul>
                @foreach ($order->items as $item)
                    <li>{{ $item->dish_name }} — {{ $item->quantity }} × {{ number_format($item->unit_price, 2) }} MAD</li>
                @endforeach
            </ul>
         <div>
    Sous-total : {{ number_format($order->subtotal, 2) }} MAD
    | TVA : {{ number_format($order->tax_amount, 2) }} MAD
    | Livraison : {{ number_format($order->delivery_fee, 2) }} MAD
    | <strong>Total : {{ number_format($order->total_amount, 2) }} MAD</strong>
</div>
    

    @empty
        <p>Aucune commande pour le moment.</p>
    @endforelse
</body>
</html>