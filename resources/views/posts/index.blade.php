<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4 text-center">{{ $title }}</h1>

    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Konten</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $index => $post)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $post->title }}</strong></td>
                    <td>{{ $post->content }}</td>
                    <td><span class="badge bg-primary">{{ $post->category->name }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
