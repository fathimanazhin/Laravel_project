<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="dashboard">

<h2>Product List</h2>

<a href="{{ route('products.create') }}">Add Product</a>

<table border="1" width="50%" align="center">

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Action</th>
</tr>

<tr>
<td>1</td>
<td>Laptop</td>
<td>50000</td>
<td><a href="#">Edit</a></td>
</tr>

<tr>
<td>2</td>
<td>Phone</td>
<td>20000</td>
<td><a href="#">Edit</a></td>
</tr>

</table>

</div>

</body>
</html>