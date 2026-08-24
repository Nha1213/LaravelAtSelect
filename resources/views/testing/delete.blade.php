<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/testing/2" method="post">
        @csrf
        @method('delete')
        <h1>are you sure</h1>
        <input type="submit" name="submit" id="submit" value="Delete">
    </form>
</body>
</html>