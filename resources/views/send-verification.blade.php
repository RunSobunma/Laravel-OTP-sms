<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <!-- Step 1: Input phone number -->
    <form method="POST" action="/send-verification">
        @csrf
        <input type="text" name="phone" placeholder="Enter phone number">
        <button type="submit">Send Code</button>
    </form>
</body>
</html>
