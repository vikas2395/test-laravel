@extends('layout')

@section('content')
<h2>Add Product</h2>
<form action="{{ route('products.store') }}" method="POST" class="mb-4">
    @csrf
    <div class="row g-2">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Product Name" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="description" class="form-control" placeholder="Description">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Add</button>
        </div>
    </div>
</form>

<h3>Product List</h3>
<table class="table table-bordered">
    <tr>
        <th>Name</th><th>Price</th><th>Qty</th><th>Description</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->quantity }}</td>
        <td>{{ $product->description }}</td>
    </tr>
    @endforeach
</table>
@endsection
