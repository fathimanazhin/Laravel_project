<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

<div class="container">

<h2>Login</h2>

<form method="POST" action="/login" autocomplete="off">

@csrf

<input type="text" name="email" placeholder="Email" required autocomplete="off">

<input type="password" name="password" placeholder="Password" required autocomplete="new-password">

<button type="submit">Login</button>

</form>

</div>

</body>
</html>