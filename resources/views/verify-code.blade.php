<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <!-- In plain HTML (output by Laravel) -->
    <form method="POST" action="/verify-code">
        <input type="hidden" name="_token" value="{{ $token }}">
        <input type="text" name="code" placeholder="Enter verification code">
        <button type="submit">Verify</button>
    </form>

</body>
</html>
