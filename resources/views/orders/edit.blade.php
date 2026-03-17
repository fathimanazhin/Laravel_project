<!DOCTYPE html>
<html>
<head>
<title>Edit Order</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h2>Edit Order</h2>

<form method="POST" action="{{ route('orders.update', $order->id) }}">
@csrf
@method('PUT')

<label>Customer</label>
<select name="customer_id" required>
    @foreach($customers as $customer)
        <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
            {{ $customer->name }}
        </option>
    @endforeach
</select>

<br><br>

<label>Product</label>
<select name="product_id" required>
    @foreach($products as $product)
        <option value="{{ $product->id }}" {{ $order->product_id == $product->id ? 'selected' : '' }}>
            {{ $product->name }}
        </option>
    @endforeach
</select>

<br><br>

<label>Quantity</label>
<input type="number" name="quantity" value="{{ $order->quantity }}" required>

<br><br>

<button type="submit">Update Order</button>

</form>

</div>

</body>
</html>