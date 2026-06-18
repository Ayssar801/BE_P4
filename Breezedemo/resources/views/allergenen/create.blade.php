@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    <div class="container">

        <h1>{{ $title }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mt-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('allergeen.store') }}">
            @csrf
            <div class="mb-3">
                <label for="naam" class="form-label">Naam</label>
                <input type="text" class="form-control" id="naam" name="naam" value="{{ old('naam') }}" required>
            </div>
            <div class="mb-3">
                <label for="omschrijving" class="form-label">Omschrijving</label>
                <input type="text" class="form-control" id="omschrijving" name="omschrijving" value="{{ old('omschrijving') }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Opslaan</button>
            <a href="{{ route('allergeen.index') }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</body>
</html>
