<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h2>Edit Product</h2>

<form method="POST" action="{{ route('products.update',1) }}">

@csrf
@method('PUT')

<input type="text" name="name" value="Laptop">

<input type="text" name="price" value="50000">

<button type="submit">Update</button>

</form>

</div>

</body>
</html>