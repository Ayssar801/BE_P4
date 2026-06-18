@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergeen Pagina</title>
</head>
<body>
    <div class="container">

        <h1>{{ $title }}</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <meta http-equiv="refresh" content="3;url={{ route('allergeen.index') }}">
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <meta http-equiv="refresh" content="3;url={{ route('allergeen.index') }}">
        @endif

        <a href="{{ route('allergeen.create') }}" class="btn btn-primary mt-2">Nieuwe Allergeen aanmaken</a>

        <table class="table table-hover table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Naam</th>
                    <th>Omschrijving</th>
                    <th>Verwijderen</th>
                    <th>Wijzigen</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($allergenen as $allergeen)
                <tr>
                    <td>{{ $allergeen->Naam }}</td>
                    <td>{{ $allergeen->Omschrijving }}</td>
                    <td>
                        <form action="{{ route('allergeen.destroy', $allergeen->Id) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je dit allergeen wilt verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Verwijderen</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('allergeen.edit', $allergeen->Id) }}" method="GET">
                            @csrf
                            @method('GET')
                            <button type="submit" class="btn btn-success btn-sm">Wijzigen</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">Geen allergenen bekend</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
