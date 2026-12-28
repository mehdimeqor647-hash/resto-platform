<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — RestoApp</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 24px; max-width: 460px;">
    <h1>Connexion</h1>
    <p><a href="{{ route('menu.index') }}">← Retour au menu</a></p>

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <p>
            <label>Email :<br>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 8px;">
            </label>
        </p>
        <p>
            <label>Mot de passe :<br>
                <input type="password" name="password" required style="width: 100%; padding: 8px;">
            </label>
        </p>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>