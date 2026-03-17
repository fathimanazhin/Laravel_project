<!DOCTYPE html>
<html>
<head>
<title>Edit Customer</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h2>Edit Customer</h2>

<form method="POST" action="{{ route('customers.update', $customer->id) }}">

@csrf
@method('PUT')

<input type="text" name="name" value="{{ $customer->name }}" required>

<br><br>

<input type="email" name="email" value="{{ $customer->email }}">

<br><br>

<input type="text" name="phone" value="{{ $customer->phone }}" required maxlength="10" pattern="[0-9]{10}">

<br><br>

<input type="text" name="company" value="{{ $customer->company }}">

<br><br>

<button type="submit">Update Customer</button>

</form>

</div>

</body>
</html>