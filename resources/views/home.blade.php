<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Home</title>
</head>
<body>
    <h1>Home</h1>
    <ul>
        <li><a href="{{ route('product.index') }}">Product list</a></li>
        <li><a href="{{ route('product.add') }}">Add product</a></li>
        <li><a href="{{ route('product.show', '123') }}">Product show (default id 123)</a></li>
        <li><a href="{{ route('student.show') }}">Sinh viên (default)</a></li>
        <li><a href="{{ route('student.show', ['Phạm Thị Thanh Hoa', '0022467']) }}">
Sinh viên: Phạm Thị Thanh Hoa (0022467)</a></li>
        <li><a href="{{ route('banco.show',8) }}">Bàn cờ 8x8</a></li>
    </ul>
</body>
</html>
