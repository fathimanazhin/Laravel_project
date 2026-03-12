<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h2>Add Product</h2>

<form method="POST" action="{{ route('products.store') }}">

@csrf

<input type="text" name="name" placeholder="Product Name">

<input type="text" name="price" placeholder="Price">

<button type="submit">Save</button>

</form>

</div>

</body>
</html>