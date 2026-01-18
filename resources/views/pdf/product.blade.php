<h1>{{ $product->name }}</h1>
<p>{{ $product->description }}</p>
<table border="1" cellpadding="5">
<tr>
<th>Brand Name</th>
<th>Detail</th>
<th>Price</th>
</tr>
@foreach($product->brands as $brand)
<tr>
<td>{{ $brand->name }}</td>
<td>{{ $brand->detail }}</td>
<td>{{ $brand->price }}</td>
</tr>
@endforeach
<tr>
<td colspan="2"><strong>Total Price</strong></td>
<td>{{ $totalPrice }}</td>
</tr>
</table>
