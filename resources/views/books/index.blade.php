<x-app-layout>

    <x-slot name="header">
        <h2>📚 Lista knjiga</h2>
    </x-slot>

    <div class="card">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="top-actions">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('books.create') }}" class="btn btn-success">
                    + Dodaj knjigu
                </a>
            @endif
        </div>

        <form method="GET" action="{{ route('books.index') }}" class="search-form">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Pretraži po naslovu, autoru ili godini..."
            >

            <button class="btn btn-primary">
                Pretraži
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </form>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Naslov</th>
                <th>Autor</th>
                <th>Godina</th>
                <th>Akcije</th>
            </tr>

            @forelse($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author->name ?? 'Nepoznat autor' }}</td>
                    <td>{{ $book->year }}</td>

                    <td>
                        <form action="{{ route('loans.store') }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button class="btn btn-primary">
                                Posudi
                            </button>
                        </form>

                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" onclick="return confirm('Obrisati knjigu?')">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Nema unesenih knjiga.
                    </td>
                </tr>
            @endforelse
        </table>

        <div class="pagination">
            {{ $books->links() }}
        </div>

    </div>

</x-app-layout>