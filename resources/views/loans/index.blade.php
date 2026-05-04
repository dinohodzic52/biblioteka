<x-app-layout>

    <x-slot name="header">
        <h2>📦 Posudbe knjiga</h2>
    </x-slot>

    <div class="card">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table">
            <tr>
                <th>Korisnik</th>
                <th>Knjiga</th>
                <th>Autor</th>
                <th>Datum posudbe</th>
                <th>Status</th>
                <th>Akcija</th>
            </tr>

            @foreach($loans as $loan)
                <tr>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->book->author->name ?? 'N/A' }}</td>
                    <td>{{ $loan->loan_date }}</td>

                    <td>
                        @if($loan->return_date)
                            <span style="color:green;">Vraćeno</span>
                        @else
                            <span style="color:red;">Posuđeno</span>
                        @endif
                    </td>

                    <td>
                        @if(!$loan->return_date)
                            <form method="POST" action="{{ route('loans.return', $loan->id) }}">
                                @csrf
                                <button class="btn btn-primary">
                                    Vrati
                                </button>
                            </form>
                        @else
                            <span style="color:gray;">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach

        </table>

    </div>

</x-app-layout>