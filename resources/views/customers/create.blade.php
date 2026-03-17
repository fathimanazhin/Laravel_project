<!DOCTYPE html>
<html>
<head>
<title>Add Customer</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h2>Add Customer</h2>

<form method="POST" action="{{ route('customers.store') }}">

@csrf

<input type="text" name="name" placeholder="Customer Name" value="{{ old('name') }}" required>

@error('name')
<div style="color:red;">{{ $message }}</div>
@enderror

<br><br>

<input type="email" name="email" placeholder="Email" value="{{ old('email') }}">

<br><br>

<input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}" required maxlength="10" pattern="[0-9]{10}">

@error('phone')
<div style="color:red;">{{ $message }}</div>
@enderror

<br><br>

<input type="text" name="company" placeholder="Company" value="{{ old('company') }}">

<br><br>

<button type="submit">Save Customer</button>

</form>

</div>

</body>
</html>