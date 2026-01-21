<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Products</title>
</head>
<body>
    <h1>Product List</h1>
    <ul>
        <li>Product A - Price: $10</li>
        <li>Product B - Price: $20</li>
        <li>Product C - Price: $30</li>
    </ul>
    <p>
        <a href="{{ route('product.add') }}"><button>Thêm sản phẩm</button></a>
    </p>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1 class="text-2xl font-bold">Product List</h1>
</body>
</html>