<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>buku</title>
</head>
<body>
    <h1>{{ $title }}</h1>

    @if(session('sucess'))
    <p style="color: pinkpastel;">{{session('sucess')}}</p>
    @endif

    @yield('content')
</body>
</html>