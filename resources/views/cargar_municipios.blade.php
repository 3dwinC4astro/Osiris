<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar Municipios</title>
</head>
<body>
    <h1>Cargar Municipios desde CSV</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/cargar-municipios" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="archivo_csv" required>
        <button type="submit">Cargar CSV</button>
    </form>
</body>
</html>
