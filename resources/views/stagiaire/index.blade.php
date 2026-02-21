<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>Stagiaires</h1>
    <a href="{{ route('stagiaires.create') }}">Create a new one</a>

    @if (session('status'))
        <div style="color: green">{{ session('status') }}</div>
    @endif

    <br>

    <form action="{{ route('stagiaires.index') }}">
        <input type="text" name="q" id="" placeholder="Search email or name..." value="{{ request('q') }}">

        <button>search</button>
    </form>

    @if (request('q'))
        <a href="{{ route('stagiaires.index') }}">
            clear search
        </a>
    @endif

    <br>

    @if ($stagiaires)
        <table border="1">
            <thead>
                <tr>
                    <th>id</th>
                    <th>first_name</th>
                    <th>last_name</th>
                    <th>email</th>
                    <th>phone</th>
                    <th>created_at</th>
                    <th>updated_at</th>
                    <th>actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stagiaires as $stagiaire)
                    <tr>
                        <td>{{ $stagiaire->id }}</td>
                        <td>{{ $stagiaire->first_name }}</td>
                        <td>{{ $stagiaire->last_name }}</td>
                        <td>{{ $stagiaire->email }}</td>
                        <td>{{ $stagiaire->phone }}</td>
                        <td>{{ $stagiaire->created_at }}</td>
                        <td>{{ $stagiaire->updated_at }}</td>
                        <td>
                            <a href="{{ route('stagiaires.show', $stagiaire->id) }}">details</a>
                            <a href="{{ route('stagiaires.edit', $stagiaire->id) }}">edit</a>

                            <form action="{{ route('stagiaires.destroy', $stagiaire->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            {{ $stagiaires->links() }}
        </div>
    @endif
</body>

</html>