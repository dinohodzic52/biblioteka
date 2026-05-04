<nav style="background:#1f2937; padding:14px 30px; color:white;">
    <div style="display:flex; justify-content:space-between; align-items:center;">

        <div style="display:flex; align-items:center; gap:25px;">
            <a href="{{ route('books.index') }}" style="color:white; text-decoration:none; font-size:20px; font-weight:bold;">
                📚 Biblioteka sistem
            </a>

            <a href="{{ route('books.index') }}" style="color:white; text-decoration:none;">
                Knjige
            </a>

            <a href="{{ route('loans.index') }}" style="color:white;">
    Posudbe
</a>

            {{-- 👇 SAMO ADMIN VIDI --}}
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('users.index') }}" style="color:white; text-decoration:none;">
                    Korisnici
                </a>
            @endif

        </div>

        <div style="display:flex; align-items:center; gap:15px;">
            
            {{ Auth::user()->name }}

            @if(Auth::user()->role === 'admin')
                <span style="color:yellow; font-size:12px;">(ADMIN)</span>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button style="background:#dc2626; color:white; border:none; padding:8px 14px; border-radius:6px;">
                    Odjavi se
                </button>
            </form>

        </div>

    </div>
</nav>