<nav style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #ddd; margin-bottom: 20px;">
    <a href="{{ route('menu.index') }}">Menu</a>
    <a href="{{ route('cart.index') }}">Panier</a>

    @auth
        <a href="{{ route('orders.index') }}">Mes commandes</a>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.orders.index') }}">Admin</a>
        @endif

        <span style="margin-left: auto; color: #555;">{{ auth()->user()->email }}</span>

        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    @else
        <a href="{{ route('login') }}" style="margin-left: auto;">Connexion</a>
    @endauth
</nav>
