<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Artworks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>


    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Mali">
    <style>
        body {
            font-family: "Mali", sans-serif;
        }
    </style>
</head>
</head>


<body class="container mt-4">

    <h1>{{ isset($editMode) && $editMode ? 'Edit Artwork' : 'Create Artwork' }}</h1>

    <form
        action="{{ isset($editMode) && $editMode ? route('artworks.update', $artwork->id) : route('artworks.insert') }}"
        method="POST">
        @csrf


        <label for="title" class="form-label">Artwork Title:</label>
        <input type="text" id="title" name="title" value="{{ old('title', $artwork->title ?? '') }}" required>
        @error('title')
            <p class="text-danger">{{ $message }}</p>
        @enderror <br> <br>



        <label for="artist_id" class="form-label">Artist Name:</label>
        <select id="artist_id" name="artist_id" required> <br><br>
            <option value="">-- Select Artist --</option>
            @foreach ($artists as $artist)
                <option value="{{ $artist->id }}"
                    {{ old('artist_id', $artwork->artist_id ?? '') == $artist->id ? 'selected' : '' }}>
                    {{ $artist->artists_name }}
                </option>
            @endforeach
        </select> <br> <br>




        <label for="exhibition_id" class="form-label">Exhibition Name:</label>
        <select id="exhibition_id" name="exhibition_id" required><br><br>
            <option value="">-- Select Exhibition --</option>
            @foreach ($exhibitions as $exhibition)
                <option value="{{ $exhibition->id }}"
                    {{ old('exhibition_id', $artwork->exhibition_id ?? '') == $exhibition->id ? 'selected' : '' }}>
                    {{ $exhibition->exhibition_name }}
                </option>
            @endforeach
        </select><br> <br>



        @if (isset($editMode) && $editMode)
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('artworks') }}" class="btn btn-secondary">Back to Create Form</a>
        @else
            <button type="submit" class="btn btn-primary">Create</button>
        @endif
    </form><br>

    <h1>List of Artworks</h1>
    <table class="table  table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Artwork Title</th>
                <th>Artist Name</th>
                <th>Exhibition Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($artworks as $artwork)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $artwork->title }}</td>
                    <td>{{ $artwork->artist->artists_name ?? '-' }}</td>
                    <td>{{ $artwork->exhibition->exhibition_name ?? '-' }}</td>
                    <td>
                        <form action="{{ route('artworks.edit', $artwork->id) }} " method="GET"
                            style="display: inline" ">
                            <button type="submit" class="btn btn-primary">Edit</button>
                        </form>

                        <a href="{{ route('artworks.delete', $artwork->id) }}" class="btn btn-danger"
                            onclick="return confirm('Are you sure?')">Delete
                        </a>
                    </td>

                </tr>
 @endforeach
        </tbody>
    </table>

</body>

</html>
