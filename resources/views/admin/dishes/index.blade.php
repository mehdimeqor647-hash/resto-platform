<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Plats</title>
</head>
<body>
    <h1>Gestion des plats</h1>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Plat</th>
                <th>Prix</th>
                <th>Disponibilité</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dishes as $dish)
                <tr>
                    <td>{{ $dish->name }}</td>
                    <td>{{ number_format($dish->price, 2) }} MAD</td>
                    <td>{{ $dish->is_available ? 'Disponible' : 'Indisponible' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.dishes.toggle', $dish) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Basculer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>