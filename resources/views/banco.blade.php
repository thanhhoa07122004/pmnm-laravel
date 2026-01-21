<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bàn cờ {{ $n }}x{{ $n }}</title>
    <style>
        .board { border-collapse: collapse; }
        .board td { width: 40px; height: 40px; }
        .dark { background: #3b2f2f; }
        .light { background: #111111; }
    </style>
</head>
<body>
    <h1>Bàn cờ {{ $n }} x {{ $n }}</h1>
    <table class="board">
        @for ($i = 0; $i < $n; $i++)
            <tr>
                @for ($j = 0; $j < $n; $j++)
                    @php $isDark = (($i + $j) % 2) === 0; @endphp
                    <td class="{{ $isDark ? 'dark' : 'light' }}"></td>
                @endfor
            </tr>
        @endfor
    </table>
    <p><a href="{{ url('/') }}">Về trang home</a></p>
</body>
</html>
