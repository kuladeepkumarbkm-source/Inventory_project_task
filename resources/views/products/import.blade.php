<!DOCTYPE html>
<html>
<head>
    <title>Import Products</title>
</head>
<body>
    <h1>Import Products</h1>

    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" required>
        <button type="submit">Upload CSV</button>
    </form>
</body>
</html>
