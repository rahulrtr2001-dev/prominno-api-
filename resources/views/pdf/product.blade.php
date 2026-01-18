<h2>Product Details</h2>

<p><strong>Product Name:</strong> {{ $product->name }}</p>
<p><strong>Description:</strong> {{ $product->description }}</p>

<hr>

<h3>Brand Details</h3>

<table width="100%" border="1" cellpadding="8">
    <tr>
        <th>Brand Name</th>
        <th>Image</th>
        <th>Price</th>
    </tr>

    @foreach($product->brands as $brand)
        <tr>
            <td>{{ $brand->name }}</td>
            <td>
                @if($brand->image)
                    <img src="{{ public_path($brand->image) }}" width="80">
                @else
                    N/A
                @endif
            </td>
            <td>{{ $brand->price }}</td>
        </tr>
    @endforeach
</table>

<hr>

<h3>Total Price: ₹{{ $totalPrice }}</h3>




<!-- <h1>{{ $product->name }}</h1>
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
</table> -->
