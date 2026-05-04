<x-app-layout>

    <x-slot name="header">
        <h2>➕ Dodaj knjigu</h2>
    </x-slot>

    <div class="card form-card">

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <label>Naslov knjige</label>
            <input type="text" name="title" value="{{ old('title') }}" required>

            <label>Autor</label>
            <select name="author_id" required>
                <option value="">-- Izaberi autora --</option>

                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>

            <label>Godina izdanja</label>
            <input type="number" name="year" value="{{ old('year') }}">

            <div class="form-actions">
                <button class="btn btn-success">
                    Sačuvaj
                </button>

                <a href="{{ route('books.index') }}" class="btn btn-secondary">
                    Nazad
                </a>
            </div>
        </form>

    </div>

</x-app-layout>