<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Commandes — RestoApp</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 24px; max-width: 960px;">
    @include('partials.nav')
    <h1>Gestion des commandes (Admin)</h1>
    
    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @forelse ($orders as $order)
        <div style="border: 1px solid #ddd; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <strong>Commande #{{ $order->id }}</strong> — Client : {{ $order->user->email ?? 'N/A' }} — Statut : <strong>{{ $order->status }}</strong><br>
            <small>Adresse : {{ $order->delivery_address }}</small>
            <ul>
                @foreach ($order->items as $item)
                    <li>{{ $item->dish_name }} — {{ $item->quantity }} × {{ number_format($item->unit_price, 2) }} MAD</li>
                @endforeach
            </ul>
            <div>Total : <strong>{{ number_format($order->total_amount, 2) }} MAD</strong></div>

            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" style="margin-top: 10px;">
                @csrf
                @method('PATCH')
                <select name="status">
                    @foreach (['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit">Mettre à jour</button>
            </form>
        </div>
    @empty
        <p>Aucune commande enregistrée.</p>
    @endforelse
</body>
</html>
