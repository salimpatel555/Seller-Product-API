<div>
    <h2>{{ $product->name }}</h2>
<p>{{ $product->description }}</p>

@foreach($product->brands as $brand)
    <p>{{ $brand->brand_name }}</p>
    <p>{{ $brand->price }}</p>
@endforeach

<h3>Total Price: {{ $total }}</h3>
</div>
