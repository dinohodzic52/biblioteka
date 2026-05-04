<x-app-layout>

    <x-slot name="header">
        <h2>👤 Lista korisnika</h2>
    </x-slot>

    <div class="card">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Email</th>
                <th>Role</th>
                <th>Akcije</th>
            </tr>

            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        @if($user->role === 'admin')
                            <span style="color:red; font-weight:bold;">ADMIN</span>
                        @else
                            USER
                        @endif
                    </td>

                    <td>

                        {{-- NE MOŽEŠ SAM SEBE MIJENJATI --}}
                        @if(auth()->id() !== $user->id)

                            {{-- POSTAVI ADMIN --}}
                            @if($user->role !== 'admin')
                                <form action="{{ route('users.makeAdmin', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-success">
                                        Admin
                                    </button>
                                </form>
                            @endif

                            {{-- VRATI NA USER --}}
                            @if($user->role === 'admin')
                                <form action="{{ route('users.makeUser', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-warning">
                                        User
                                    </button>
                                </form>
                            @endif

                            {{-- OBRIŠI --}}
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" onclick="return confirm('Obrisati korisnika?')">
                                    Delete
                                </button>
                            </form>

                        @else
                            <span style="color:gray;">(Vi)</span>
                        @endif

                    </td>
                </tr>
            @endforeach

        </table>

    </div>

</x-app-layout>