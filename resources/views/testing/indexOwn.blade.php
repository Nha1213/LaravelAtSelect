<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Welcome to visit our website.</h1>
    <a href="/">Home</a> <br>
    <a href="{{ route('home') }}">Home</a>

    <hr>

    <a href="{{ url('/testing') }}">Testing Index</a>
    <a href="{{ route('testing.index') }}">Testing Index</a>
    
    <hr>

    <a href="{{ url('/testing/3') }}">Testing Show</a>
    <a href="{{ route('testing.show', ['testing' => 3]) }}">Testing Show</a>
    <a href="{{ route('testing.show', 5) }}">Testing Show</a>

    <hr>

    <a href="{{ url('/testing/create')}}">Testing Create</a>
    <a href="{{ route('testing.create')}}">Testing Create</a>

    <hr>

    <a href="{{ url('/testing/3/edit') }}">Testing edit</a>
    <a href="{{ route('testing.edit', ['testing' => 3]) }}">Testing edit</a>
    <a href="{{ route('testing.edit', 5) }}">Testing edit</a>
</body>
</html>