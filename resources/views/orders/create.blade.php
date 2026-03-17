<!DOCTYPE html>
<html>
<head>
<title>Create Order</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h2>Create Order</h2>

<form method="POST" action="{{ route('orders.store') }}">

@csrf

<label>Customer</label>
<select name="customer_id" required>
    @foreach($customers as $customer)
        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
    @endforeach
</select>

<br><br>

<label>Product</label>
<select name="product_id" required>
    @foreach($products as $product)
        <option value="{{ $product->id }}">{{ $product->name }}</option>
    @endforeach
</select>

<br><br>

<label>Quantity</label>
<input type="number" name="quantity" value="1" required>

<br><br>

<button type="submit">Create Order</button>

</form>

</div>

</body>
</html>